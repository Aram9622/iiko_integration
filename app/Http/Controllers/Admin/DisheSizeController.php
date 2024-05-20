<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\DisheSize\DisheSizeCreateRequest;
use App\Http\Requests\DisheSize\DisheSizeUpdateRequest;
use App\Http\Resources\DisheSizeResource;
use App\Models\Dishe;
use App\Models\DisheSize;
use App\Models\Menu;
use App\Models\Project;

class DisheSizeController extends BaseController
{
    public function show(Project $project, Menu $menu, Dishe $dishe, DisheSize $size)
    {
        return $this->baseJson(data: new DisheSizeResource($size));
    }

    public function create(DisheSizeCreateRequest $request, Project $project, Menu $menu, Dishe $dishe)
    {
        if ($dishe->hasMaxNumberOfSizes()) {
            return $this->baseJson(
                success: false,
                message: ResponseHelper::error(__('dishe_sizes.messages.create.max', ['max' => config('app.max_sizes_per_dish')])),
                status: 400
            );
        }

        $fields = $request->validated();

        \DB::transaction(function() use ($dishe, $fields) {
            $size = $dishe->sizes()->create($fields);

            if ($size->is_default) {
                $dishe->sizes()
                    ->whereKeyNot($size->id)
                    ->update(['is_default' => false]);
            }
        });

        return $this->baseJson(message: ResponseHelper::success(__('dishe_sizes.messages.create.success')), status: 201);
    }

    public function update(DisheSizeUpdateRequest $request, Project $project, Menu $menu, Dishe $dishe, DisheSize $size)
    {
        $fields = $request->validated();

        \DB::transaction(function () use ($dishe, $size, $fields)
        {
            $size->fill($fields)->saveOrFail();

            if ($size->is_default) {
                $dishe->sizes()
                    ->whereKeyNot($size->id)
                    ->update(['is_default' => false]);
            }
        });


        return $this->baseJson(message: ResponseHelper::success(__('dishe_sizes.messages.update.success')));
    }

    public function destroy(Project $project, Menu $menu, Dishe $dishe, DisheSize $size)
    {
        if ($dishe->hasMinNumberOfSizes())
        {
            return $this->baseJson(
                success: false,
                message: ResponseHelper::error(__('dishe_sizes.messages.delete.min')),
                status: 400
            );
        }

        if ($size->active && $dishe->sizes()->active()->count() === 1) {
            return $this->baseJson(
                success: false,
                message: ResponseHelper::error(__('dishe_sizes.messages.delete.active')),
                status: 400
            );
        }

        $size->delete();

        return $this->baseJson(message: ResponseHelper::success(__('dishe_sizes.messages.delete.success')));
    }

    public function getAll(Project $project, Menu $menu, Dishe $dishe)
    {
        $sizes = $dishe->sizes()
            ->when(request('active'), function($query) {
                return $query->active();
            })
            ->orderBy('order', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(request('limit', 10));

        return DisheSizeResource::collection($sizes);
    }
}
