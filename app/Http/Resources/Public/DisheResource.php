<?php

namespace App\Http\Resources\Public;

use Illuminate\Http\Resources\Json\JsonResource;

class DisheResource extends JsonResource
{
    private $apiUrl;
    private $imagesBaseUrl;

    public function __construct($resource)
    {
        parent::__construct($resource);

        $this->apiUrl = config('app.admin_api_url');
        $this->imagesBaseUrl = config('upmenu.paths.images.dishes');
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
            'price' => (float) $this->price,
            'weight' => $this->weight,
            'kcal' => $this->kcal,
            'proteins' => $this->proteins,
            'fats' => $this->fats,
            'carbohydrates' => $this->carbohydrates,
            'active' => (bool) $this->active,
            'description' => $this->whenNotNull($this->description),
            'photo' => $this->when($this->photo, "{$this->apiUrl}/storage/{$this->imagesBaseUrl}{$this->photo}"),
        ];
    }
}
