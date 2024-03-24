<?php

namespace App\Services;

use App\Api\IikoApi;
use App\Exceptions\IikoException;
use App\Services\IikoTokenService;

class IikoApiService
{
  private IikoApi $api;
  private IikoTokenService $tokenService;


  public function __construct(IikoApi $iikoApi)
  {
    $this->api = $iikoApi;
    $this->tokenService = app(IikoTokenService::class);

    $this->api->setToken($this->tokenService->getToken());
  }

  public function request(string $method = 'GET', string $endpoint = '', array $formParams = [], $withToken = true)
  {
    try {
      return $this->api->request($method, $endpoint, $formParams, $withToken);
    } catch (IikoException $e) {
      if ($e->getCode() === 401) {
        $token = $this->tokenService->refreshToken();

        $this->api->setToken($token);

        return $this->api->request($method, $endpoint, $formParams, $withToken);
      }

      throw new IikoException($e->getMessage(), $e->getCode());
    }
  }
}
