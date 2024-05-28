<?php

namespace App\Http\Requests\Order;

use App\Models\Order;
use App\Models\Project;
use App\Rules\OrderDisheSizesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * @property Project $project
 */
class OrderCreateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'table_id' => [
                Rule::excludeIf(fn() => $this->project->isPointType()),
                'required',
                'numeric',
                Rule::exists('tables', 'id')->where(function ($query) {
                    # проверка принадлежности стола и заказа к одному проекту
                    return $query->where('project_id', $this->project->id)->where('active', 1)->whereNull('deleted_at');
                }),
                Rule::unique('orders')->where(function ($query) {
                    # проверка доступности стола (нет ли на нем заказов в указанных статусах)
                    return $query->where('table_id', $this->table_id)->whereIn('status', [Order::NEW, Order::WORK]);
                }),
            ],
            'dishe_sizes' => ['required', 'array', 'min:1', new OrderDisheSizesRule($this->project)],
        ];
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

    public function messages(): array
    {
        return [
            'table_id.unique' => __('orders.messages.update.table.unique'),
        ];
    }
}
