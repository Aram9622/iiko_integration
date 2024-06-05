<?php

namespace App\Listeners;

use App\Events\IikoApiTokenIssuedEvent;
use App\Models\IntegrationIiko;

class UpdateIikoIntegrationTokenListener
{
    public function handle(IikoApiTokenIssuedEvent $event)
    {
        IntegrationIiko::query()
            ->where('api_key', $event->apiKey)
            ->update(['token' => $event->token]);
    }
}
