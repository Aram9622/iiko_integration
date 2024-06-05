<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Resources\OrganizationResource;
use App\Models\IntegrationIiko;
use App\Services\IikoService;
use Illuminate\Http\JsonResponse;

class IikoController extends BaseController
{
    public function __construct(
        protected IikoService $iikoService
    ) {}

    /**
     * Get organizations from IIKO
     *
     * @return JsonResponse
     */
    public function getOrganizations(IntegrationIiko $integrationIiko): JsonResponse
    {
        $organizations = $this->iikoService
            ->withAuth(
                apiKey: $integrationIiko->api_key,
                token: $integrationIiko->token
            )
            ->getOrganizations();

        return $this->baseJson(data: OrganizationResource::collection($organizations));
    }
}
