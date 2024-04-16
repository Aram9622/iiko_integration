<?php

namespace App\Http\Requests\IikoTerminal;

use App\Http\Requests\BaseRequest;
use App\Models\IikoTerminal;
use App\Rules\IikoTerminalActiveRule;
use App\Rules\IikoTerminalTypeRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * @property IikoTerminal $iikoTerminal
 */
class IikoTerminalUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'name' => ['string', 'max:255'],
            'type' => [
                'integer',
                Rule::in(array_values(IikoTerminal::TYPES)),
                new IikoTerminalTypeRule($this->iikoTerminal),
            ],
            'active' => [
                'boolean',
                new IikoTerminalActiveRule($this->iikoTerminal),
            ],
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors' => $validator->errors(),
        ])->setStatusCode(400));
    }
}
