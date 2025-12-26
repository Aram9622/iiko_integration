<?php

namespace App\Services\Integration;

use App\Adapters\Integrations\IIkoIntegrationAdapter;
use App\Contracts\IntegrationContract;
use App\Enums\IntegrationTypesEnum;
use App\Services\Integration\IIKO\IIkoService;
use InvalidArgumentException;

final class IntegrationFactory
{
    public static function make(string $integration): IntegrationContract
    {
        return match ($integration) {
            IntegrationTypesEnum::IIKO->value => new IIkoIntegrationAdapter(new IIkoService()),
            IntegrationTypesEnum::R_KEEPER->value => "",
            default => throw new InvalidArgumentException("Unsupported integration: {$integration}")
        };
    }
}