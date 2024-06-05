<?php

namespace App\Api;

use App\Events\IikoApiTokenIssuedEvent;
use App\Exceptions\IikoException;
use Exception;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class IikoApi implements ApiInterface
{
    protected ?string $apiKey = null;

    protected ?string $token = null;

    protected PendingRequest $client;

    public function __construct($baseUrl)
    {
        $this->client = Http::baseUrl($baseUrl);
    }

    public function setApiKey(?string $apiKey): self
    {
        $this->apiKey = $apiKey;

        return $this;
    }

    public function setToken(?string $token): self
    {
        $this->token = $token;

        return $this;
    }

    public function issueToken(): void
    {
        $token = $this->request('POST', 'access_token', [
            'apiLogin' => $this->apiKey,
        ], false)['token'];

        $this->setToken($token);

        event(new IikoApiTokenIssuedEvent($this->apiKey, $this->token));
    }

    public function request(string $method, string $endpoint, array $options, bool $withToken = true)
    {
        $method = Str::lower($method);

        try {
            $response = $this->client
                ->when($withToken && $this->token, function (PendingRequest $request) {
                    $request->withToken($this->token);
                })
                ->when($withToken, function(PendingRequest $request) {
                    $request->retry(2, 0, function (Exception $exception, PendingRequest $request) {
                        if ($exception instanceof RequestException && $exception->response->unauthorized()) {
                            $this->issueToken();
                            $request->withToken($this->token);

                            return true;
                        }

                        return false;
                    }, false);
                })
                ->throw()
                ->{$method}($endpoint, $options);
        }
        catch (RequestException $e)
        {
            if ($e->response->clientError()) {
                throw new IikoException('Ошибка клиента: ' . $e->getMessage(), $e->getCode());
            }

            throw new IikoException('Сетевая ошибка: ' . $e->getMessage(), $e->getCode());
        }

        return $response->json();
    }
}
