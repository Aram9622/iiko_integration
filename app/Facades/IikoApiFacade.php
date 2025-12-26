<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/***
 * @method static request(string $method, string $endpoint, array $options, bool $withToken = true)
 * @method static setBaseUrl()
 * @method static setApiKey(?string $apiKey):void
 * @method static setToken(?string $token):void
 *
 */

class IikoApiFacade extends Facade
{
    public static function getFacadeAccessor()
    {
        return "iiko-api";
    }
}