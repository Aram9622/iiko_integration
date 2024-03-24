<?php

namespace App\Http\Requests\OrderDishe;

use App\Helpers\ResponseHelper;
use App\Rules\DishesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class OrderDisheRequest extends FormRequest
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
                    'dishes' => ['required', 'array', 'min:1', new DishesRule($this->project, $this->order)],
                ];
            case 'DELETE':
                return [
                    'order_dishe_ids' => ['required', 'array', 'min:1'],
                    'order_dishe_ids.*' => [
                        'numeric',
                        Rule::exists('order_dishe', 'id')->where(function ($query) {
                            return $query->where('order_id', $this->order->id);
                        })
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
