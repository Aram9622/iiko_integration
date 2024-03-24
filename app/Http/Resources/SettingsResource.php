<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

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

            'sector' => $this->whenNotNull($this->sector),
            # добавить 6 символов в конце
            'signature' => $this->when($this->signature, Str::mask(Str::limit($this->signature, 32), '*', 6)),
            'tax' => $this->whenNotNull($this->tax),
            'taxationSystem' => $this->whenNotNull($this->taxation_system),
        ];
    }
}
