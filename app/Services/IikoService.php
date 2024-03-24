<?php

namespace App\Services;

class IikoService
{
    protected IikoApiService $apiService;

    public function __construct()
    {
        $this->apiService = app(IikoApiService::class);
    }

    /**
     * @return array
     * @throws \App\Exceptions\IikoException
     */
    public function getOrganizations(): array
    {
        # метод указан по спецификации iiko
        $response = $this->apiService->request('POST', 'organizations', [
            'returnAdditionalInfo' => true,
        ]);

        return $response?->organizations ?? [];
    }
}
