<?php

namespace App\Http\Controllers;

use App\Events\EmailConfirmationEvent;
use App\Helpers\ResponseHelper;
use App\Http\Requests\Auth\EmailVerificationRequest;
use App\Http\Requests\User\UserUpdateRequest;
use App\Http\Resources\UserResource;
use App\Repositories\ImageRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends BaseController
{
    protected $imageRepository;

    public function __construct(ImageRepository $imageRepository)
    {
        $this->imageRepository = $imageRepository;
    }

    public function show(Request $request)
    {
        return $this->baseJson(data: new UserResource($request->user()));
    }

    public function update(UserUpdateRequest $request)
    {
        $user = $request->user();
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

        if ($request->has('password_current')) {
            if(!Hash::check($request->password_current, $request->user()->password)) {
                return $this->baseJson(success: false, status: 400, message: ResponseHelper::error(__('auth.password')));
            }

            $fields['password'] = bcrypt($request->password);
        }

        $user->fill($fields);
        $user->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('users.messages.updated')));
    }

    public function confirmEmail(EmailVerificationRequest $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->baseJson(success: false, status: 400, message: ResponseHelper::error(__('users.messages.confirmed.email.before')));
        }

        $request->fulfill();

        return $this->baseJson(message: ResponseHelper::success(__('users.messages.confirmed.email.now')));
    }
    
    public function confirmEmailSend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->baseJson(success: false, status: 400, message: ResponseHelper::error(__('users.messages.confirmed.email.before')));
        }
        
        event(new EmailConfirmationEvent($request->user()));

        return $this->baseJson(message: ResponseHelper::success(__('users.messages.confirmed.email.send')));
    }
}
