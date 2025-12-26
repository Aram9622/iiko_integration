<?php

namespace App\Services\Integration;

use App\Contracts\IntegrationContract;
use App\Facades\IikoApiFacade;
class IntegrationManager
{
    public static function integrate($integration): IntegrationContract
    {
        IikoApiFacade::setApiKey($integration->api_key);
        IikoApiFacade::setToken($integration->token);
        return IntegrationFactory::make($integration->name);
    }
}