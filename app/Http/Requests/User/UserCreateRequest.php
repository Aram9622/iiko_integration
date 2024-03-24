<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\Crypt;

class UserCreateRequest extends FormRequest
{
    public function rules()
    {
        
        return [
            'first_name' => ['required', 'string', 'min:1', 'max:255'],
            'last_name' => ['required', 'string', 'min:1', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email', 'max:255'],
            'phone' => ['required', 'unique:users,phone', 'regex:/^7([0-9]*)$/', 'max:11'],
            'password' => ['required', 'string', 'confirmed', 'min:8', 'max:32'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'ip' => request()->ip(),
        ]);
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors' => $validator->errors(),
        ])->setStatusCode(400));
    }

    public function deCryptHash($hash)
    {
        try {
            return Crypt::decryptString($hash);
        } catch (\Throwable $e) {
            abort(500);
        }
    }
}
