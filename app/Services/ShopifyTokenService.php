<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Handles Shopify expiring offline access tokens.
 *
 * - migrate(): exchanges a legacy non-expiring token for an expiring one (irreversible).
 * - refresh(): renews an expiring token with its refresh token.
 * - ensureFresh(): called before API use; refreshes (or lazily migrates) when needed.
 *
 * The row is locked (SELECT ... FOR UPDATE) so a shop never refreshes/exchanges concurrently.
 */
class ShopifyTokenService
{
	const TOKEN_TYPE = 'urn:shopify:params:oauth:token-type:offline-access-token';

	// refresh this many seconds before the access token really expires
	const LEEWAY = 300;

	/**
	* Make sure the user's access token is usable. Returns true if the token was changed.
	* Never throws: on failure the existing token is left untouched.
	*/
	public function ensureFresh(User $user): bool
	{
		try {
			if (empty($user->shopify_refresh_token)) {
				// legacy non-expiring token: only migrate automatically when enabled
				if (! config('shopify-app.expiring_tokens_auto_migrate')) {
					return false;
				}
				return $this->run($user, 'migrate');
			}

			if ($this->needsRefresh($user)) {
				return $this->run($user, 'refresh');
			}
		} catch (\Throwable $e) {
			Log::error('Shopify token ensureFresh failed for '.$user->name.': '.$e->getMessage());
		}

		return false;
	}

	public function needsRefresh(User $user): bool
	{
		return $user->shopify_access_token_expires_at === null
			|| Carbon::parse($user->shopify_access_token_expires_at)->subSeconds(self::LEEWAY)->isPast();
	}

	/**
	* Exchange a legacy token for an expiring one. Returns true on success.
	*/
	public function migrate(User $user): bool
	{
		return $this->run($user, 'migrate');
	}

	public function refresh(User $user): bool
	{
		return $this->run($user, 'refresh');
	}

	/**
	 * Exchange an authorization code for an expiring access token and refresh token on install.
	 *
	 * @param string $shopDomain
	 * @param string $code
	 * @return array|null
	 */
	public function requestExpiringToken(string $shopDomain, string $code): ?array
	{
		try {
			$response = Http::asForm()->timeout(20)->post('https://'.$shopDomain.'/admin/oauth/access_token', [
				'client_id' => config('shopify-app.api_key'),
				'client_secret' => config('shopify-app.api_secret'),
				'code' => $code,
				'expiring' => 1,
			]);

			$data = $response->json();
			if ($response->successful() && ! empty($data['access_token'])) {
				return $data;
			}

			Log::warning('Shopify requestExpiringToken failed for '.$shopDomain.' ['.$response->status().']: '.($data['error_description'] ?? $data['error'] ?? $response->body()));
		} catch (\Throwable $e) {
			Log::error('Shopify requestExpiringToken error for '.$shopDomain.': '.$e->getMessage());
		}

		return null;
	}

	protected function run(User $user, string $mode): bool
	{
		return DB::transaction(function () use ($user, $mode) {
			// re-read under lock: another request may have already done the work
			$fresh = User::where('id', $user->id)->lockForUpdate()->first();
			if (! $fresh) {
				return false;
			}

			if ($mode === 'migrate' && ! empty($fresh->shopify_refresh_token)) {
				$this->copyTokens($fresh, $user);
				return true;
			}
			if ($mode === 'refresh' && ! $this->needsRefresh($fresh)) {
				$this->copyTokens($fresh, $user);
				return true;
			}

			$params = $mode === 'migrate'
				? [
					'grant_type' => 'urn:ietf:params:oauth:grant-type:token-exchange',
					'subject_token' => $fresh->password,
					'subject_token_type' => self::TOKEN_TYPE,
					'requested_token_type' => self::TOKEN_TYPE,
					'expiring' => 1,
				]
				: [
					'grant_type' => 'refresh_token',
					'refresh_token' => $fresh->shopify_refresh_token,
				];

			$response = Http::asForm()->timeout(20)->post('https://'.$fresh->name.'/admin/oauth/access_token', $params + [
				'client_id' => config('shopify-app.api_key'),
				'client_secret' => config('shopify-app.api_secret'),
			]);

			$data = $response->json();
			if (! $response->successful() || empty($data['access_token']) || empty($data['refresh_token'])) {
				Log::warning('Shopify token '.$mode.' failed for '.$fresh->name.' ['.$response->status().']: '.($data['error'] ?? $response->body()));
				return false;
			}

			// persisted inside the same transaction, before anything else uses the token
			$fresh->password = $data['access_token'];
			$fresh->password_updated_at = Carbon::now();
			$fresh->shopify_refresh_token = $data['refresh_token'];
			$fresh->shopify_access_token_expires_at = Carbon::now()->addSeconds((int) ($data['expires_in'] ?? 3600));
			$fresh->shopify_refresh_token_expires_at = Carbon::now()->addSeconds((int) ($data['refresh_token_expires_in'] ?? 7776000));
			$fresh->save();

			$this->copyTokens($fresh, $user);

			return true;
		});
	}

	protected function copyTokens(User $from, User $to): void
	{
		foreach (['password', 'shopify_refresh_token', 'shopify_access_token_expires_at', 'shopify_refresh_token_expires_at'] as $attr) {
			$to->setAttribute($attr, $from->getAttribute($attr));
		}
		$to->syncOriginal();
	}
}
