<?php

namespace App\Http\Requests\OrderDetail;

use App\Helpers\ResponseHelper;
use App\Models\Order;
use App\Models\Project;
use App\Rules\OrderDisheSizesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

/**
 * @property Project $project
 * @property Order $order
 */
class OrderDetailRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('updateDishes', $this->order);
    }

    public function rules()
    {
        switch ($this->getMethod())
        {
            case 'PATCH':
                return [
                    'dishe_sizes' => [
                        'required',
                        'array',
                        'min:1',
                        new OrderDisheSizesRule($this->project, $this->order)
                    ],
                ];
            case 'DELETE':
                return [
                    'order_detail_ids' => ['required', 'array', 'min:1'],
                    'order_detail_ids.*' => [
                        'required',
                        'integer',
                        Rule::exists('order_details', 'id')
                            ->where('order_id', $this->order->id)
                            ->withoutTrashed(),
                    ],
                ];
        }
    }

    protected function prepareForValidation()
    {
        $this->merge([
            //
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
            'message' => ResponseHelper::error(__('orders.messages.update.denied')),
        ])->setStatusCode(403));
    }
}
