<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\IntegrationContract;
use App\Facades\IntegrationManagerFacade;
use App\Http\Controllers\BaseController;
use App\Http\Resources\OrganizationResource;
use App\Models\Integration;
use App\Models\IntegrationProvider;
use App\Models\Project;
use App\Services\Integration\IntegrationFactory;
use App\Services\Integration\IntegrationManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IntegrationController extends BaseController
{

    /**
     * Get organizations from IIKO
     *
     * @return JsonResponse
     */
    public function getOrganizations(IntegrationProvider $integration): JsonResponse
    {
        $organizations = IntegrationManagerFacade::integrate($integration)->getOrganizations();
        return $this->baseJson(data: OrganizationResource::collection($organizations));
    }

    public function syncIntegrationData(Request $request, Integration $project)
    {
        $integration = IntegrationManagerFacade::integrate($project);
        $menus = $integration->getMenus();
        $syncTypes = [
            'sync_price' => 'price',
            'sync_stop_list' => 'stop_list',
            'sync_new_dishes' => 'new_dishes',
        ];

        foreach ($syncTypes as $requestKey => $syncType) {
            if ($request->has($requestKey)) {
                $integration->concentrateSync($project, $menus, $syncType, $integration);
                break;
            }
        }

//        if (!isset($data)) {
//            $data = $this->syncService->runGlobalSync($project, $menus);
//        }

        return $this->baseJson(data: "Синхронизация запущена пожалуйста подождите.");
    }
}
