<?php

namespace App\Http\Requests\Order\Public;

use App\Models\Order;
use App\Rules\OrderDisheSizesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class OrderCreateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'table_id' => [
                'required',
                'numeric',
                # проверка стола на активность и удаление здесь не требуется
                # потому что активность стола проверяется в PublicAccess
                # а то, что он не удален, через биндинг моделей при роутинге
                Rule::unique('orders')->where(function ($query) {
                    # проверка доступности стола (нет ли на нем заказов в указанных статусах)
                    return $query->where('table_id', $this->table_id)->whereIn('status', [Order::NEW, Order::WORK]);
                }),
            ],
            'dishe_sizes' => ['required', 'array', 'min:1', new OrderDisheSizesRule($this->table->project)],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'table_id' => $this->table->id,
        ]);
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors' => $validator->errors(),
        ])->setStatusCode(400));
    }

    public function messages(): array
    {
        return [
            'table_id.unique' => __('orders.messages.update.table.unique'),
        ];
    }
}
