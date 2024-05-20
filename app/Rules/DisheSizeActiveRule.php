<?php

namespace App\Rules;

use App\Models\DisheSize;
use Illuminate\Contracts\Validation\InvokableRule;

class DisheSizeActiveRule implements InvokableRule
{
    public function __construct(
        protected DisheSize $disheSize
    ) {}

    public function __invoke($attribute, $value, $fail)
    {
        if (!$value && $this->disheSize->dishe->hasMinNumberOfSizes()) {
            return $fail(__('dishe_sizes.messages.update.active'));
        }
    }
}
