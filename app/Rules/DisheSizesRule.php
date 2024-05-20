<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\InvokableRule;

class DisheSizesRule implements InvokableRule
{
    public function __invoke($attribute, $value, $fail)
    {
        if ($this->hasMultipleDefaultSizes($value)) {
            $fail(__('dishes.messages.update.sizes.default'));
        }
    }

    protected function hasMultipleDefaultSizes(array $sizes): bool
    {
        return collect($sizes)
            ->where('is_default', true)
            ->count() > 1;
    }
}
