<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class InviteResource extends JsonResource
{
    private $appUrl;

    public function __construct($resource)
    {
        parent::__construct($resource);

        $this->appUrl = config('app.admin_url');
    }

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'userId' => $this->user_id,
            'role' => $this->type,
            'used_at' => $this->when($this->used_at, $this->used_at),
            'link' => $this->whenNotNull($this->used_at, $this->appUrl . '/auth/register/' . Crypt::encryptString($this->id)),
            'user' => new EmployeeResource($this->user),
            'createdAt' => $this->created_at,
        ];
    }
}
