<?php

namespace App\Providers;

use App\Services\Integration\IntegrationFactory;
use App\Services\Integration\IntegrationManager;
use Illuminate\Support\ServiceProvider;

class IntegrationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(IntegrationFactory::class);
        $this->app->singleton(IntegrationManager::class);

        $this->app->bind("integration-manager", function (){
            return new IntegrationManager();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
    }
}
