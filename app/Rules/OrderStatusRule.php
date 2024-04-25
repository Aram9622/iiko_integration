<?php

namespace App\Rules;

use App\Models\Order;
use Illuminate\Contracts\Validation\InvokableRule;

class OrderStatusRule implements InvokableRule
{
    private Order $order;

    public function __construct (Order $order) {
        $this->order = $order;
    }

    /**
     * Run the validation rule.
     *
     * @param string  $attribute
     * @param mixed  $value
     * @param \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString $fail
     * @return void
     */
    public function __invoke($attribute, $value, $fail)
    {
        if (!$this->order?->user) {
            return $fail('Нельзя изменять статус заказа, пока не назначен ответственный');
        }

        if (!$this->order->canChangeStatus($value)) {
            return $fail(__('orders.messages.update.status.denied'));
        }

        # TODO: возможно, в будущем стоит просто удалять такие заказы
        if ($value !== Order::CANCEL && !$this->order->hasDetails()) {
            return $fail('У пустого заказа смена статуса запрещена');
        }
    }
}
