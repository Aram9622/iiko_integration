<?php

namespace App\Http\Resources\Public;

use App\Models\OrderDetail;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OrderDetail
 */
class OrderDetailResource extends JsonResource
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
            'dishe' => $this->when(
                $this->relationLoaded('disheSize') && $this->disheSize->relationLoaded('dishe'),
                fn() => new DisheResource($this->disheSize->dishe),
            ),
            'disheSize' => new DisheSizeResource($this->whenLoaded('disheSize')),
            'amount' => $this->amount,
            'quantity' => $this->quantity,
            'comment' => $this->comment,
            'paidBackAt' => $this->whenNotNull($this->paid_back_at),
            'createdAt' => $this->created_at,
        ];
    }
}
