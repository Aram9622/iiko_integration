<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Resources\OrganizationResource;
use App\Models\IntegrationIiko;
use App\Services\IikoService;
use Illuminate\Http\JsonResponse;

class IikoController extends BaseController
{
    private IikoService $iikoService;

    public function __construct()
    {
        if (auth('api')->check()) {
            $this->iikoService = new IikoService();
        }
    }

    /**
     * Get organizations from IIKO
     *
     * @return JsonResponse
     */
    public function getOrganizations(IntegrationIiko $integrationIiko): JsonResponse
    {
        $organizations = $this->iikoService->getOrganizations();

        return $this->baseJson(data: OrganizationResource::collection($organizations));
    }
}
