<?php

namespace App\Http\Requests\OrderDetail;

use App\Helpers\ResponseHelper;
use App\Models\Order;
use App\Rules\OrderReverseRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

/**
 * @property Order $order
 */
class OrderDetailReverseRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('orderReverse', $this->order);
    }

    public function rules()
    {
        return [
            'b2p_id' => ['required', 'integer', 'min:1'],
            'order_detail_ids' => ['required', 'array', 'min:1'],
            'order_detail_ids.*' => [
                'required',
                'integer',
                Rule::exists('order_details', 'id')
                    ->where('order_id', $this->order->id)
                    ->whereNull('paid_back_at')
                    ->withoutTrashed(),
            ],
            'paid_back_at' => [new OrderReverseRule()],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'b2p_id' => $this->order->b2p_id,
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
