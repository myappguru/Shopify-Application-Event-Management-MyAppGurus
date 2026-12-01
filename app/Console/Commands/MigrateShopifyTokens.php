<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\ShopifyTokenService;
use Illuminate\Console\Command;

class MigrateShopifyTokens extends Command
{
	protected $signature = 'shopify:migrate-tokens
		{--shop= : Only migrate this shop domain (e.g. store.myshopify.com)}
		{--dry-run : List the shops that would be migrated without calling Shopify}
		{--limit= : Stop after this many shops}';

	protected $description = 'Exchange legacy non-expiring offline tokens for expiring ones';

	public function handle(ShopifyTokenService $tokens)
	{
		$query = User::whereNotNull('password')
			->where('password', '!=', '')
			->whereNull('shopify_refresh_token');

		if ($this->option('shop')) {
			$query->where('name', $this->option('shop'));
		}
		if ($this->option('limit')) {
			$query->limit((int) $this->option('limit'));
		}

		$users = $query->get();
		$this->info($users->count().' shop(s) with a non-expiring token.');

		$ok = 0;
		$failed = [];
		foreach ($users as $user) {
			if ($this->option('dry-run')) {
				$this->line('would migrate '.$user->name);
				continue;
			}

			if ($tokens->migrate($user)) {
				$ok++;
				$this->line('migrated  '.$user->name);
			} else {
				$failed[] = $user->name;
				$this->warn('failed    '.$user->name);
			}
		}

		if (! $this->option('dry-run')) {
			$this->info("Migrated: $ok, failed: ".count($failed).' (see storage/logs for reasons)');
		}

		return 0;
	}
}
