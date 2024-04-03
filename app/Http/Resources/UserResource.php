<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'firstName' => $this->first_name,
            'lastName' => $this->last_name,
            'role' => $this->role,
            'email' => $this->email,
            'phone' => $this->phone,
            'emailVerifiedAt' => $this->email_verified_at,
            'avatar' => $this->when($this->avatar, "{$this->apiUrl}/storage/{$this->imagesBaseUrl}{$this->avatar}"),
            // TODO: временное решение, пока у сотрудника может быть 1 проект
            'project' => $this->when(in_array($this->role, [User::USER, User::ADMIN]), new ProjectResource($this->projects->first())),
        ];
    }
}
