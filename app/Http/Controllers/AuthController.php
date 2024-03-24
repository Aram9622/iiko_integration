<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\RestoreAccountRequest;
use App\Http\Requests\User\UserCreateRequest;
use App\Models\Invite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Laravel\Passport\Client;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;

use App\Helpers\ResponseHelper;

class AuthController extends BaseController
{
    public function login(LoginRequest $request)
    {
        $client = Client::query()->where('password_client', 1)->first();
        $role = User::query()->ByUserEmail($request->email)->get()->value('role');

        $response = Http::asForm()->post(config('app.admin_api_url').'/oauth/token', [
            'grant_type' => 'password',
            'client_id' => $client->id,
            'client_secret' => $client->secret,
            'username' => $request->email,
            'password' => $request->password,
            'scope' => $role,
        ]);

        if ($response->status() === 200) {
            return response()->json([
                'access_token' => $response['access_token'],
            ])->withCookie('refresh_token', $response['refresh_token'], 86400);
        }

        return $this->baseJson(success: false, message: ResponseHelper::error(__('auth.failed')), status: 400);
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();

        return $this->baseJson(message: ResponseHelper::info(__('auth.logout')));
    }

    public function register(RegisterRequest $request)
    {
        $fields = [...$request->validated(), ...$request->only(['role', 'ip'])];
        $fields['password'] = bcrypt($fields['password']);

        if (!$user = User::create($fields)) {
            return $this->baseJson(success: false, message: ResponseHelper::error(__('auth.register_failed')), status: 400);
        }

        event(new \Illuminate\Auth\Events\Registered($user));

        return $this->baseJson(message: ResponseHelper::success(__('auth.register')));
    }

    public function registerInvite(UserCreateRequest $request, string $hash)
    {
        $inviteId = $request->deCryptHash($hash);
        $invite = Invite::NotUsed()->findOrFail($inviteId);

        $fields = [...$request->validated(), ...$request->only(['ip'])];

        $user = $invite->user()->create([
            ...$fields,
            'invite_id' => $invite->id,
            'role' => $invite->type,
            'password' => bcrypt($fields['password']),
        ]);

        $user->projects()->attach(['project_id' => $invite->project_id]);
        $invite->used();

        event(new \Illuminate\Auth\Events\Registered($user));
        event(new \App\Events\UserRegisteredByInviteEvent($invite->load(['owner', 'user', 'project'])));

        return $this->baseJson(message: ResponseHelper::success(__('auth.register')));
    }

    public function token(Request $request)
    {
        $client = Client::query()->where('password_client', 1)->first();

        $response = Http::asForm()->post(config('app.admin_api_url').'/oauth/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $request->cookie('refresh_token'),
            'client_id' => $client->id,
            'client_secret' => $client->secret,
            'scope' => '',
        ]);

        if ($response->status() === 200) {
            return response()->json([
                'access_token' => $response['access_token'],
            ])->withCookie('refresh_token', $response['refresh_token'], 86400);
        }

        return $this->baseJson(success: false, message: ResponseHelper::error(__('auth.token.failed')), status: 401);
    }

    public function restore(Request $request)
    {
        $request->validate(['email' => 'required|email|max:255']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? $this->baseJson(message: ResponseHelper::info(__($status)))
            : $this->baseJson(success: false, message: ResponseHelper::error(__($status)), status: 400);
    }

    public function restoreAccount(RestoreAccountRequest $request)
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = bcrypt($password);
                $user->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? $this->baseJson(message: ResponseHelper::success(__($status)))
            : $this->baseJson(success: false, message: ResponseHelper::error(__($status)), status: 400);
    }

}
