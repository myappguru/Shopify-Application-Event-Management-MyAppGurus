<?php

namespace App\Actions;

use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use Osiset\ShopifyApp\Actions\InstallShop as BaseInstallShop;
use Osiset\ShopifyApp\Objects\Enums\AuthMode;
use Osiset\ShopifyApp\Objects\Values\AccessToken;
use Osiset\ShopifyApp\Objects\Values\NullAccessToken;
use Osiset\ShopifyApp\Objects\Values\ShopDomain;
use Osiset\ShopifyApp\Util;
use App\Services\ShopifyTokenService;

/**
 * Custom InstallShop action that requests expiring offline tokens (Shopify 2026+ standard)
 * with robust fallback to ensure zero install failures.
 */
class InstallShop extends BaseInstallShop
{
    /**
     * Execution.
     *
     * @param ShopDomain  $shopDomain The shop ID.
     * @param string|null $code       The code from Shopify.
     *
     * @return array
     */
    public function __invoke(ShopDomain $shopDomain, ?string $code): array
    {
        // Get the shop
        $shop = $this->shopQuery->getByDomain($shopDomain, [], true);
        if ($shop === null) {
            // Shop does not exist, make them and re-get
            $this->shopCommand->make($shopDomain, NullAccessToken::fromNative(null));
            $shop = $this->shopQuery->getByDomain($shopDomain);
        }

        // Access/grant mode
        $apiHelper = $shop->apiHelper();
        $grantMode = $shop->hasOfflineAccess() ?
            AuthMode::fromNative(Util::getShopifyConfig('api_grant_mode', $shop)) :
            AuthMode::OFFLINE();

        // If there's no code
        if (empty($code)) {
            return [
                'completed' => false,
                'url' => $apiHelper->buildAuthUrl($grantMode, Util::getShopifyConfig('api_scopes', $shop)),
                'shop_id' => $shop->getId(),
            ];
        }

        try {
            // if the store has been deleted, restore the store to set the access token
            if ($shop->trashed()) {
                $shop->restore();
            }

            $tokenService = app(ShopifyTokenService::class);
            $tokenData = $tokenService->requestExpiringToken($shopDomain->toNative(), $code);

            if ($tokenData && ! empty($tokenData['access_token'])) {
                $this->shopCommand->setAccessToken($shop->getId(), AccessToken::fromNative($tokenData['access_token']));

                // Update the shop model directly with refresh token and expiration dates
                $shop->password = $tokenData['access_token'];
                $shop->password_updated_at = Carbon::now();
                if (! empty($tokenData['refresh_token'])) {
                    $shop->shopify_refresh_token = $tokenData['refresh_token'];
                    $shop->shopify_access_token_expires_at = Carbon::now()->addSeconds((int) ($tokenData['expires_in'] ?? 3600));
                    $shop->shopify_refresh_token_expires_at = Carbon::now()->addSeconds((int) ($tokenData['refresh_token_expires_in'] ?? 7776000));
                }
                $shop->save();

                return [
                    'completed' => true,
                    'url' => null,
                    'shop_id' => $shop->getId(),
                ];
            }

            // Fallback to default getAccessData if expiring request didn't return a token
            Log::info("InstallShop: Falling back to getAccessData for {$shopDomain->toNative()}");
            $data = $apiHelper->getAccessData($code);
            $this->shopCommand->setAccessToken($shop->getId(), AccessToken::fromNative($data['access_token']));

            // If fallback succeeded, attempt lazy migration immediately
            $tokenService->ensureFresh($shop);

            return [
                'completed' => true,
                'url' => null,
                'shop_id' => $shop->getId(),
            ];
        } catch (Exception $e) {
            Log::error("InstallShop failed for {$shopDomain->toNative()}: " . $e->getMessage());

            return [
                'completed' => false,
                'url' => null,
                'shop_id' => null,
            ];
        }
    }
}
