<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Dishe\DisheCreateRequest;
use App\Http\Requests\Dishe\DisheUpdateRequest;
use App\Http\Resources\DisheResource;
use App\Models\Dishe;
use App\Models\Menu;
use App\Models\Project;
use App\Repositories\ImageRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class DisheController extends BaseController
{
    protected ImageRepository $imageRepository;

    public function __construct(ImageRepository $imageRepository)
    {
        $this->imageRepository = $imageRepository->disk('dishe_photos');
    }

    public function show(Project $project, Menu $menu, Dishe $dishe)
    {
        $dishe->load(['sizes', 'category']);

        return $this->baseJson(data: new DisheResource($dishe));
    }

    public function create(DisheCreateRequest $request, Project $project, Menu $menu)
    {
        $fields = $request->validated();

        if ($request->hasFile('photo')) {
            $fields['photo'] = $this->imageRepository->saveImage($request->photo);
        }

        DB::transaction(function () use ($menu, $fields)
        {
            $dish = $menu->dishes()->create($fields);

            if (count($fields['sizes']) === 1) {
                $fields['sizes'][0]['name'] = 'Основной размер';
            }

            $dish->sizes()->createMany($fields['sizes']);
        });

        return $this->baseJson(message: ResponseHelper::success(__('dishes.messages.created')), status: 201);
    }

    public function update(DisheUpdateRequest $request, Project $project, Menu $menu, Dishe $dishe)
    {
        $isPhoto = $request->hasFile('photo');
        $isNullablePhoto = $request->has('photo') && !$isPhoto;
        $isDeletePhoto = $dishe->photo && ($isNullablePhoto || $isPhoto);
        $fields = $request->validated();

        if ($isPhoto) {
            $fields['photo'] = $this->imageRepository->saveImage($request->photo);
        }

        if ($isDeletePhoto) {
            $this->imageRepository->deleteImage($dishe->photo);
        }

        DB::transaction(function() use ($dishe, $fields) {
            $dishe->fill($fields);
            $dishe->saveOrFail();

            if (!empty($fields['sizes'])) {
                foreach ($fields['sizes'] as $size) {
                    $dishe->sizes()->find($size['id'])->update($size);
                }
            }
        });

        return $this->baseJson(message: ResponseHelper::success(__('dishes.messages.update.success')));
    }

    public function destroy(Project $project, Menu $menu, Dishe $dishe)
    {
        DB::transaction(function () use($dishe) {
            // TODO: добавлять изображения в таблицу БД (после чего поменять местами)
            $dishe->delete();
            $this->imageRepository->deleteImage($dishe->photo);
        });

        return $this->baseJson(message: ResponseHelper::success(__('dishes.messages.deleted')));
    }

    public function getAll(Project $project, Menu $menu)
    {
        $positions = $menu->dishes()
            ->with('category', 'sizes')
            ->when(request('q'), function($query, $q) {
                return $query->SearchByName($q);
            })
            ->when(request('active'), function($query) {
                return $query->active();
            })
            ->orderBy('order', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(request('limit', 10));

        return DisheResource::collection($positions);
    }
}
