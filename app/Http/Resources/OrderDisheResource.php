<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderDisheResource extends JsonResource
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
            'id' => $this->pivot->id,
            'disheId' => $this->pivot->dishe_id,
            'name' => $this->name,
            'price' => (float) $this->pivot->price,
            'quantity' => $this->pivot->quantity,
            'photo' => $this->when($this->photo, "{$this->apiUrl}/storage/{$this->imagesBaseUrl}{$this->photo}"),
            'comment' => $this->whenNotNull($this->pivot->comment),
            'paidBackAt' => $this->when($this->pivot->paid_back_at, Carbon::parse($this->pivot->paid_back_at)),
            'createdAt' => $this->pivot->created_at,
        ];
    }
}
