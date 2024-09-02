<?php

namespace App\Http\Resources;

use App\Models\Shift;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Shift
 */
class ShiftResource extends JsonResource
{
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
            'number' => $this->number,
            'openedByUser' => new EmployeeResource($this->openedByUser),
            'closedByUser' => new EmployeeResource($this->closedByUser),
            'closedAt' => $this->closedAt,
            'createdAt' => $this->created_at,
        ];
    }
}
