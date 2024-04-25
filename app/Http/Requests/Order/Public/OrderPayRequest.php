<?php

namespace App\Http\Requests\Order\Public;

use App\Helpers\ResponseHelper;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Table;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * @property Table $table
 */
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
                'integer',
                Rule::exists('orders')
                    ->where('table_id', $this->table_id)
                    ->where('status', Order::WORK)
                    ->withoutTrashed(),
            ],
            'type' => [
                'integer',
                Rule::in(array_values(Payment::TYPES)),
            ],
            'order_detail_ids' => [
                'exclude_unless:type,' . Payment::TYPES['PARTIAL'],
                'required',
                'array',
            ],
            'order_detail_ids.*' => [
                'required',
                'integer',
                Rule::exists('order_details', 'id')
                    ->where(fn($q) => $q->where('order_id', $this->table->currentOrder->id))
                    ->whereNull('paid_back_at')
                    ->where('status', '!=', OrderDetail::PAID)
                    ->withoutTrashed(),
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
