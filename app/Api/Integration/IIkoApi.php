<?php

namespace App\Api\Integration;

use App\Events\IikoApiTokenIssuedEvent;
use App\Exceptions\IikoException;
use Exception;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

final class IIkoApi
{
    protected static ?string $apiKey = null;

    protected static  ?string $token = null;

    protected static  PendingRequest $client;

    public function __construct()
    {}

    public static function setBaseUrl(): void
    {
        self::$client = Http::baseUrl(config("integrations.iiko.url"));
    }
    public static function setApiKey(?string $apiKey): void
    {
        self::$apiKey = $apiKey;
    }

    public static function setToken(?string $token): void
    {
        self::$token = $token;
    }

    /**
     * @throws IikoException
     */
    protected static function issueToken(): void
    {
        $token = self::request('POST', 'access_token', [
            'apiLogin' => self::$apiKey,
        ], false)['token'];

        self::setToken($token);

        event(new IikoApiTokenIssuedEvent(self::$apiKey, self::$token));
    }

    public static function request(string $method, string $endpoint, array $options, bool $withToken = true)
    {
        $method = Str::lower($method);
        try {
            $response = self::$client
                ->when($withToken && self::$token, function (PendingRequest $request) {
                    $request->withToken(self::$token);
                })
                ->when($withToken, function(PendingRequest $request) {
                    $request->retry(2, 0, function (Exception $exception, PendingRequest $request) {
                        if ($exception instanceof RequestException && $exception->response->unauthorized()) {
                            self::issueToken();
                            $request->withToken(self::$token);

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