<?php

namespace App\Providers;

use App\Api\ApiInterface;
use App\Api\Best2PayApi;
use App\Api\IikoApi;
use App\Services\WebSocketNotification;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(ApiInterface::class, function() {
            return new Best2PayApi(config('app.b2p_api_url'));
        });

        $this->app->singleton(IikoApi::class, function ($app) {
            return new IikoApi(config('integrations.iiko.url'));
        });

        $this->app->singleton(
            WebSocketNotification::class,
            function ($app) {
                return new WebSocketNotification(config('app.WEB_SOCKET_HOST'), config('app.WEB_SOCKET_ENDPOINT'));
            }
        );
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
