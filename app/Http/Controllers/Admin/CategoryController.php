<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Category\CategoryCreateRequest;
use App\Http\Requests\Category\CategoryUpdateRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Project;

class CategoryController extends BaseController
{
    public function show(Project $project, Menu $menu, Category $category)
    {
        return $this->baseJson(data: new CategoryResource($category));
    }

    public function create(CategoryCreateRequest $request, Project $project, Menu $menu)
    {
        $menu->categories()->create($request->validated());

        return $this->baseJson(message: ResponseHelper::success(__('categories.messages.created')), status: 201);
    }

    public function update(CategoryUpdateRequest $request, Project $project, Menu $menu, Category $category)
    {
        $category->fill($request->validated());
        $category->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('categories.messages.updated')));
    }

    public function destroy(Project $project, Menu $menu, Category $category)
    {
        $category->delete();

        return $this->baseJson(message: ResponseHelper::success(__('categories.messages.deleted')));
    }

    public function getAll(Project $project, Menu $menu)
    {
        $categories = $menu->categories()
            ->when(request('q'), function($query, $q) {
                return $query->SearchByName($q);
            })
            ->when(request('active'), function($query) {
                return $query->active();
            })
            ->orderBy('order', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(request('limit', 10));

        return CategoryResource::collection($categories);
    }
}
