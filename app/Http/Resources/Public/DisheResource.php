<?php

namespace App\Http\Resources\Public;

use App\Models\Dishe;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin Dishe
 */
class DisheResource extends JsonResource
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
            'name' => $this->name,
            'active' => (bool) $this->active,
            'description' => $this->whenNotNull($this->description),
            'photo' => $this->when($this->photo, Storage::disk('dishe_photos')->url($this->photo)),
            'sizes' => DisheSizeResource::collection($this->whenLoaded('activeSizes')),
        ];
    }
}
