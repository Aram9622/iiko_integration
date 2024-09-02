<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProjectResource extends JsonResource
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
            'type' => $this->type,
            'active' => $this->active,
            'alias' => $this->alias,
            'logo' => $this->when($this->logo, Storage::disk('project_logos')->url($this->logo)),
            'cover' => $this->when($this->cover, Storage::disk('project_covers')->url($this->cover)),
            'settings' => new SettingsResource($this->settings),
            'tariff' => new ProjectTariffResource($this->currentTariff ?? $this->lastTariff),
            'tariffRequest' => new TariffRequestResource($this->currentTariffRequest),
            'integration' => new IntegrationResource($this->integration),
            'shift' => new ShiftResource($this->activeShift),
        ];
    }
}
