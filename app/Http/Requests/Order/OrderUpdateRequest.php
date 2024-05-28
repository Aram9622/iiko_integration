<?php

namespace App\Http\Requests\Order;

use App\Helpers\ResponseHelper;
use App\Models\Order;
use App\Models\Project;
use App\Rules\OrderStatusRule;
use App\Rules\UserAssigneeToOrderRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * @property Project $project
 * @property Order $order
 */
class OrderUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('update', $this->order);
    }

    public function rules()
    {
        return [
            'table_id' => [
                Rule::excludeIf(fn() => $this->project->isPointType()),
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
            'user_id' => [
                'numeric',
                'exists:users,id',
                new UserAssigneeToOrderRule($this->project),
            ],
            'status' => [
                'string',
                new OrderStatusRule($this->order),
            ],
            'total_person' => ['numeric', 'min:1', 'max:99'],
        ];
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

    public function messages(): array
    {
        return [
            'table_id.unique' => __('orders.messages.update.table.unique'),
        ];
    }
}
