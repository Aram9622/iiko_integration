<?php

namespace App\Rules;

use App\Models\IikoTerminal;
use Illuminate\Contracts\Validation\InvokableRule;

class IikoTerminalActiveRule implements InvokableRule
{
    public function __construct (
        protected IikoTerminal $iikoTerminal
    ) {}

    public function __invoke($attribute, $value, $fail)
    {
        if ($this->iikoTerminal->isMainType() && !$value) {
            return $fail(__('iiko_terminals.messages.update.active.main'));
        }
    }
}
