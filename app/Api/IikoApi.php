<?php

namespace App\Api;

use App\Exceptions\IikoException;
use GuzzleHttp\Client;

final class IikoApi implements ApiInterface
{
  private $client;
  private $token;

  public function __construct($baseUrl)
  {
    $this->client = new Client([
      'base_uri' => $baseUrl,
    ]);
  }

  public function setToken($token)
  {
    $this->token = $token;
  }

  public function request(string $method = 'GET', string $endpoint = '', array $formParams = [], $withToken = true)
  {
    try {
      $key = match ($method) {
        'GET' => 'query',
        default => 'json',
      };

      $options[$key] = $formParams;

      if ($this->token && $withToken) {
        $options['headers'] = [
          'Authorization' => "Bearer {$this->token}",
        ];
      }

      $response = $this->client->request($method, $endpoint, $options);

      $json = json_decode($response->getBody());
    } catch (\GuzzleHttp\Exception\ClientException $e) {
      throw new IikoException('Ошибка клиента: ' . $e->getMessage(), $e->getCode());
    } catch (\GuzzleHttp\Exception\GuzzleException $e) {
      throw new IikoException('Сетевая ошибка: ' . $e->getMessage(), $e->getCode());
    }

    return $json;
  }  
}
