<?php

namespace App\Http\Resources;

use App\Models\DisheSize;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin DisheSize
 */
class DisheSizeResource extends JsonResource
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
            'price' => $this->price,
            'weight' => $this->weight,
            'kcal' => $this->kcal,
            'proteins' => $this->proteins,
            'fats' => $this->fats,
            'carbohydrates' => $this->carbohydrates,
            'isDefault' => $this->is_default,
            'order' => $this->order,
            'active' => $this->active,
        ];
    }
}
