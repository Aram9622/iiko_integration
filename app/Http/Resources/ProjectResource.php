<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    private $apiUrl;
    private $imagesBaseUrl;

    public function __construct($resource)
    {
        parent::__construct($resource);

        $this->apiUrl = config('app.admin_api_url');
        $this->imagesBaseUrl = config('upmenu.paths.images.projects');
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
            'name' => $this->name,
            'type' => $this->type,
            'active' => $this->active,
            'alias' => $this->alias,
            'logo' => $this->when($this->logo, "{$this->apiUrl}/storage/{$this->imagesBaseUrl}{$this->logo}"),
            'settings' => new SettingsResource($this->settings),
            'tariff' => new ProjectTariffResource($this->currentTariff ?? $this->lastTariff),
            'tariffRequest' => new TariffRequestResource($this->currentTariffRequest),
            'integration' => new IntegrationResource($this->integration)
        ];
    }
}