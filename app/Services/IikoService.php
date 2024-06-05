<?php

namespace App\Services;

use App\Api\IikoApi;
use Illuminate\Support\Traits\Conditionable;

class IikoService
{
    use Conditionable;

    protected IikoApi $iikoApi;

    public function __construct(IikoApi $iikoApi)
    {
        $this->iikoApi = $iikoApi;
    }

    public function withAuth(?string $apiKey = null, ?string $token = null): self
    {
        if ($apiKey) {
            $this->iikoApi->setApiKey($apiKey);
        }

        if ($token) {
            $this->iikoApi->setToken($token);
        }

        return $this;
    }

    public function getOrganizations(): array
    {
        $response = $this->iikoApi->request('POST', 'organizations', [
            'returnAdditionalInfo' => true,
        ]);

        return $response['organizations'] ?? [];
    }
}
