<?php

namespace App\Http\Requests\Modifier;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ModifierUpdateRequest extends FormRequest
{
    public function rules()
    {
        switch ($this->getMethod())
        {
            case 'PATCH':
                return [
                    'name' => ['required_without_all:'. $this->getWithoutName('name'), 'string', 'min:1', 'max:255'],
                    'order' => ['required_without_all:'. $this->getWithoutName('order'), 'numeric', 'min:0', 'max:32767'],
                    'active' => ['required_without_all:'. $this->getWithoutName('active'), 'boolean'],
                    'price' => ['required_without_all:'. $this->getWithoutName('price'), 'numeric', 'between:0,150000'],
                ];
            case 'PUT':
                return [
                    'name' => ['required', 'string', 'min:1', 'max:32'],
                    'order' => ['required', 'numeric', 'min:0', 'max:32767'],
                    'active' => ['required', 'boolean'],
                    'price' => ['required', 'numeric', 'between:0,150000'],
                ];
        }
    }

    public function getWithoutName(string $field)
    {
        return implode(',', array_diff(['name', 'active', 'order', 'price'], [$field]));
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
