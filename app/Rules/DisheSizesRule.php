<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\InvokableRule;

class DisheSizesRule implements InvokableRule
{
    public function __invoke($attribute, $value, $fail)
    {
        if ($this->hasMultipleActiveSizes($value)) {
            $fail(__('dishes.messages.update.sizes.default'));
        }
    }

    protected function hasMultipleActiveSizes(array $sizes): bool
    {
        return collect($sizes)
            ->where('is_default', true)
            ->count() > 1;
    }
}
