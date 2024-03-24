<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProjectTariffResource extends JsonResource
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
            'tariffId' => $this->tariff->id,
            'name' => $this->tariff->name,
            'type' => $this->tariff->type,
            'price' => $this->price,
            'validFrom' => $this->valid_from,
            'validTill' => $this->valid_till,
            'paidAt' => $this->paid_at,
            'percent' => $this->percent,
            'active' => $this->active,
        ];
    }
}
