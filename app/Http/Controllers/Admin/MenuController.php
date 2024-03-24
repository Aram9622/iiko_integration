<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Menu\MenuCreateRequest;
use App\Http\Requests\Menu\MenuUpdateRequest;
use App\Http\Resources\MenuResource;
use App\Models\Project;
use App\Models\Menu;

class MenuController extends BaseController
{
    public function show(Project $project, Menu $menu)
    {
        return $this->baseJson(data: new MenuResource($menu));
    }

    public function create(MenuCreateRequest $request, Project $project)
    {
        $project->menus()->create($request->validated());
        
        return $this->baseJson(message: ResponseHelper::success(__('menu.messages.created')), status: 201);
    }

    public function destroy(Project $project, Menu $menu)
    {
        $menu->delete();

        return $this->baseJson(message: ResponseHelper::success(__('menu.messages.deleted')));
    }

    public function update(MenuUpdateRequest $request, Project $project, Menu $menu)
    {
        $menu->fill($request->validated());
        $menu->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('menu.messages.updated')));
    }

    public function getAll(Project $project, Menu $menu)
    {
        $menus = $project->menus()
            ->when(request('q'), function($query, $q) {
                return $query->SearchByName($q);
            })
            ->when(request('active'), function($query) {
                return $query->active();
            })
            ->when(request('activeCategories'), function($query) {
                return $query->whereHas('activeCategories');
            })
            ->when(request('activeDishes'), function($query) {
                return $query->whereHas('activeDishes');
            })
            ->orderBy('order', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(request('limit', 10));

        return MenuResource::collection($menus);
    }
}
