<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Osiset\ShopifyApp\Actions\InstallShop as BaseInstallShop;
use App\Actions\InstallShop as CustomInstallShop;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(BaseInstallShop::class, CustomInstallShop::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
