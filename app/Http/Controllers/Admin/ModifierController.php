<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Modifier\ModifierCreateRequest;
use App\Http\Requests\Modifier\ModifierUpdateRequest;
use App\Http\Resources\ModifierResource;
use App\Models\Menu;
use App\Models\Modifier;
use App\Models\Project;

class ModifierController extends BaseController
{
    public function show(Project $project, Menu $menu, Modifier $modifier)
    {
        return $this->baseJson(data: new ModifierResource($modifier));
    }

    public function create(ModifierCreateRequest $request, Project $project, Menu $menu)
    {
        $menu->modifiers()->create($request->validated());

        return $this->baseJson(message: ResponseHelper::success(__('modifiers.messages.created')), status: 201);
    }

    public function destroy(Project $project, Menu $menu, Modifier $modifier)
    {
        $modifier->delete();

        return $this->baseJson(message: ResponseHelper::success(__('modifiers.messages.deleted')));
    }

    public function update(ModifierUpdateRequest $request, Project $project, Menu $menu, Modifier $modifier)
    {
        $modifier->fill($request->validated());
        $modifier->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('modifiers.messages.updated')));
    }

    public function getAll(Project $project, Menu $menu)
    {
        return ModifierResource::collection($menu->modifiers()->orderBy('id', 'desc')->paginate(request('limit', 10)));
    }
}
