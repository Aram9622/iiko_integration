<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\User\UserUpdateRequest;
use App\Http\Resources\EmployeeResource;
use App\Models\Project;
use App\Models\User;
use App\Repositories\ImageRepository;
use Illuminate\Http\Request;

class EmployeeController extends BaseController
{
    protected $imageRepository;

    public function __construct(ImageRepository $imageRepository)
    {
        $this->imageRepository = $imageRepository;
    }

    public function show(Project $project, User $user)
    {
        return $this->baseJson(data: new EmployeeResource($user));
    }

    public function update(UserUpdateRequest $request, Project $project, User $user)
    {
        $isAvatar = $request->hasFile('avatar');
        $isNullableAvatar = $request->has('avatar') && !$isAvatar;
        $isDeleteAvatar = $user->avatar && ($isNullableAvatar || $isAvatar);
        $fields = $request->validated();

        if ($isAvatar) {
            $fields['avatar'] = $this->imageRepository->saveImage($request->avatar, config('upmenu.paths.images.users'));
        }

        if ($isDeleteAvatar) {
            $this->imageRepository->deleteImage($user->avatar, config('upmenu.paths.images.users'));
        }

        if ($request->has('password')) {
            $fields['password'] = bcrypt($request->password);
        }

        $user->fill($fields);
        $user->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('users.messages.updated')));
    }

    public function destroy(Project $project, User $user)
    {
        # TODO: переделать на update
        $project->users()->detach($user->id);

        event(new \App\Events\EmployeeDestroyEvent($user, $project));

        return $this->baseJson(message: ResponseHelper::success(__('users.messages.deleted')));
    }

    public function getAll(Request $request, Project $project)
    {
        # TODO-NEW: искать можно только
        # owner - все
        # админы - только сотрудники
        # сотрудники - не могут искать
        $users = $project->users()
            ->when($request->get('role'), function($query, $role) {
                return $query->ByRole($role);
            })
            ->when(request('q'), function($query, $q) {
                return $query->SearchByFullName($q);
            })
            ->orderBy('id', 'desc')
            ->paginate($request->get('limit', 10));

        return EmployeeResource::collection($users);
    }
}
