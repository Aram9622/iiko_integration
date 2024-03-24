<?php

namespace App\Api;

use App\Exceptions\B2pException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

class Best2PayApi implements ApiInterface
{
  private $client;

  public function __construct($baseUrl)
  {
    $this->client = new Client([
      'base_uri' => $baseUrl,
    ]);
  }

  public function request(string $method = 'GET', string $endpoint = '', array $formParams = [])
  {
    try {
      $key = match ($method) {
        'GET' => 'query',
        default => 'form_params',
      };

      $response = $this->client->request($method, $endpoint, [
        $key => $formParams,
      ]);
    } catch (ClientException $e) {
      throw new B2pException($e->getMessage(), 500);
    }

    $xml = simplexml_load_string($response->getBody());

    if ($xml->code && $xml->description) {
      throw new B2pException($xml->description . " ($xml->code)", 400);
    }

    return $xml;
  }
}