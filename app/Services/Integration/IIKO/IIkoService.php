<?php

namespace App\Services\Integration\IIKO;

use App\Facades\IikoApiFacade;
use App\Jobs\SyncPriceJob;
use App\Jobs\SyncStopListJob;
use App\Models\Menu;
use App\Models\Project;
use Illuminate\Support\Traits\Conditionable;

class IIkoService
{
    use Conditionable;
    public function __construct()
    {
        IikoApiFacade::setBaseUrl();
    }
    public function getOrganizations(): array
    {
        $response = IikoApiFacade::request('POST', '1/organizations', [
            'returnAdditionalInfo' => true,
        ]);
        return $response['organizations'] ?? [];
    }

    public function getMenus()
    {
        $response = IikoApiFacade::request('POST', '2/menu', [
            'returnAdditionalInfo' => true,
        ]);
        return $response['externalMenus'];
    }

    public function getExternalMenuById($menuId)
    {
        $response = IikoApiFacade::request('POST', '2/menu/by_id', [
            'returnAdditionalInfo' => true,
            "externalMenuId" => '22401',
            "organizationIds" => 'b117ef7d-e63e-4b87-8847-3bdcd4b1e5c4'
        ]);
        return $response['organizations'] ?? [];
    }

    public function concentrateSync($project, $menus, $syncType, $integration)
    {
        foreach ($menus as $menu) {
            $externalMenu = $integration->getExternalMenuById($project->integration->uuid, $menu->external_uuid);
            $menu = Menu::query()
                ->where('external_uuid', $menu->external_uuid)
                ->first();

            foreach ($externalMenu['itemsGroups'] as $group) {
                if ($syncType === 'prices') {
                    dispatch(new SyncPriceJob($group['items']));
                }
                if ($syncType === 'stop_list') {
                    dispatch(new SyncStopListJob($group['items'], $menu));
                }
                if ($syncType === 'new_dishes') {

                }
            }
        }
    }
}
