<?php

namespace App\Http\Requests\Order\Public;

use App\Helpers\ResponseHelper;
use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class OrderPayRequest extends FormRequest
{
    public function authorize()
    {
        # проверяем, если ли активный динамический тариф
        # проверяем, включена ли онлайн оплата
        return $this->table->project->isActiveDynamicTariff() && $this->table->project->isOnlinePayment();
    }

    // TODO-NEW: если на заказе нет позиций и/или общая сумма заказа равна 0 (использовать кастомное правило)
    public function rules()
    {
        return [
            'table_id' => [
                'required',
                'numeric',
                Rule::exists('orders')->where(function ($query) {
                    # проверка доступности заказа на текущем столе к оплате
                    return $query->where('table_id', $this->table_id)->where('status', Order::WORK);
                }),
            ],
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

    public function failedAuthorization() {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => ResponseHelper::error(__('tariffs.messages.denied_pay')),
        ])->setStatusCode(403));
    }
}
