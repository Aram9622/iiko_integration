<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\InvokableRule;

class OrderReverseRule implements InvokableRule
{
    public function __invoke($attribute, $value, $fail)
    {
        if ($value !== null) {
            $fail('Денежные средства по заказу были возвращены ранее');
        }
    }
}
