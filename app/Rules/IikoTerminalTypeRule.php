<?php

namespace App\Rules;

use App\Models\IikoTerminal;
use Illuminate\Contracts\Validation\InvokableRule;

class IikoTerminalTypeRule implements InvokableRule
{
    public function __construct (
        protected IikoTerminal $iikoTerminal
    ) {}

    public function __invoke($attribute, $value, $fail)
    {
        if ($this->iikoTerminal->isMainType()) {
            return $fail(__('iiko_terminals.messages.update.type.main'));
        }

        if ($this->iikoTerminal->isReserveType() && $value !== IikoTerminal::TYPES['MAIN']) {
            return $fail(__('iiko_terminals.messages.update.type.reserve'));
        }
    }
}
