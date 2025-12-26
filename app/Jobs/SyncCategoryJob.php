<?php

namespace App\Jobs;

use App\Adapters\CategoryAdapter;
use App\Models\Category;
use App\Models\Integration;
use App\Models\Menu;
use App\Services\IikoService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncCategoryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $menu_uuid;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(string $menu_uuid)
    {
        $this->menu_uuid = $menu_uuid;
    }

    /**
     * @return void
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function handle(): void
    {
        $service = app()->make(IikoService::class);
        $menu = Menu::query()
            ->where('external_uuid', $this->menu_uuid)
            ->first();
        $integration = Integration::query()
            ->where('project_id', $menu->project_id)
            ->first();

        $externalMenu = $service
            ->withAuth(
                apiKey: $integration->integrationable->api_key,
                token: $integration->integrationable->token
            )
            ->getExternalMenuById($integration->uuid, $menu->external_uuid);

        foreach ($externalMenu['productCategories'] as $category) {
            $categoryData = CategoryAdapter::prepare($category, $menu->id);
            Category::query()
                ->updateOrCreate(['external_uuid' => $categoryData['external_uuid']], $categoryData);
        }
        foreach ($externalMenu['itemGroups'] as $group) {
            dispatch(new SyncDisheJob($group['items'], $menu->id));
        }
    }
}
