<?php

namespace App\Http\Requests\Table;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class TableUpdateRequest extends FormRequest
{
    public function rules()
    {
        switch ($this->getMethod())
        {
            case 'PATCH':
                return [
                    'name' => ['string', 'min:1', 'max:255'],
                    'active' => ['boolean'],
                    'order' => ['numeric', 'min:0', 'max:32767'],
                ];
            case 'PUT':
                return [
                    'name' => ['required', 'string', 'min:1', 'max:255'],
                    'active' => ['required', 'boolean'],
                    'order' => ['required', 'numeric', 'min:0', 'max:32767'],
                ];
        }
    }

    protected function prepareForValidation()
    {
        $this->merge([
            //
        ]);
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors' => $validator->errors(),
        ])->setStatusCode(400));
    }
}
