<?php

namespace App\Services;

use App\Api\IikoApi;
use App\Models\IntegrationIiko;

class IikoTokenService
{
    private $api;
    private $iiko;

    public function __construct(IikoApi $iikoApi)
    {
        $this->api = $iikoApi;
        $this->iiko = IntegrationIiko::query()
            ->where('user_id', auth('api')->id())
            ->where('id', request()->route('integrationIiko')) //TODO Временное решение
            ->firstOrFail();
    }

    public function getToken(): string
    {
        if (!$this->iiko->token) {
            $response = $this->requestToken();

            $this->updateToken($response->token);
        }

        return $this->iiko->token;
    }

    public function refreshToken(): string
    {
        $response = $this->requestToken();

        $this->updateToken($response->token);

        return $response->token;
    }

    public function updateToken(string $token): bool
    {
        $this->iiko->token = $token;
        return $this->iiko->save();
    }

    public function requestToken()
    {
        return $this->api->request('POST', 'access_token', [
            'apiLogin' => $this->iiko->api_key,
        ], false);
    }
}
