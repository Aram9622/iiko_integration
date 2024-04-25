<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Order
 */
class OrderResource extends JsonResource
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
            'status' => $this->status,
            'user' => new EmployeeResource($this->user),
            'table' => new TableResource($this->table),
            'details' => OrderDetailResource::collection($this->whenLoaded('details')),
            'totalPrice' => round($this->total_price, 2),
            'totalPerson' => $this->total_person,
            'paidBackAt' => $this->paid_back_at,
            'createdAt' => $this->created_at,
        ];
    }
}
