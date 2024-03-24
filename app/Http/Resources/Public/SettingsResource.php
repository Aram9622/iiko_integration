<?php

namespace App\Http\Resources\Public;

use Illuminate\Http\Resources\Json\JsonResource;

class SettingsResource extends JsonResource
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
            'onlinePayment' => $this->online_payment,
            'onlineOrder' => $this->online_order,
            'prepayment' => $this->prepayment,
            'showCallWaiter' => $this->show_call_waiter,
            'showTips' => $this->show_tips,
        ];
    }
}
