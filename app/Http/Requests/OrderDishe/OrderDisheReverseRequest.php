<?php

namespace App\Http\Requests\OrderDishe;

use App\Helpers\ResponseHelper;
use App\Rules\OrderReverseRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class OrderDisheReverseRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('orderReverse', $this->order);
    }

    public function rules()
    {
        return [
            'b2p_id' => ['required', 'integer', 'min:1'],
            'order_dishe_ids' => ['required', 'array', 'min:1'],
            'order_dishe_ids.*' => [
                'numeric',
                Rule::exists('order_dishe', 'id')->where(function ($query) {
                    return $query->where('order_id', $this->order->id)->whereNull('paid_back_at');
                })
            ],
            'paid_at' => ['required', 'date', 'after:-3 day'],
            'paid_back_at' => [new OrderReverseRule()],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'b2p_id' => $this->order->b2p_id,
            'paid_at' => $this->order->paid_at,
            'paid_back_at' => $this->order->paid_back_at,
        ]);
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors' => $validator->errors(),
        ])->setStatusCode(400));
    }

    public function failedAuthorization() {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => ResponseHelper::error(__('orders.messages.reverse.denied')),
        ])->setStatusCode(403));
    }
}
