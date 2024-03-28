<?php

namespace App\Http\Requests\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class UserUpdateRequest extends FormRequest
{
    public function rules()
    {
        switch ($this->getMethod())
        {
            case 'PATCH':
                return [
                    'first_name' => ['string', 'min:1', 'max:255'],
                    'last_name' => ['string', 'min:1', 'max:255'],
                    'email' => ['email', 'unique:users,email,'.$this->id, 'max:255'],
                    'phone' => ['unique:users,phone,'.$this->id, 'regex:/^7([0-9]*)$/', 'max:11'],
                    'password' => ['string', 'confirmed', 'min:8', 'max:32'],
                    'password_current' => ['required_with:password', 'string', 'min:8', 'max:32'],
                    'avatar' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:10240'],
                    'tips' => ['nullable', 'string', 'max:255'],
                ];
            case 'PUT':
                return [
                    'first_name' => ['required', 'string', 'min:1', 'max:255'],
                    'last_name' => ['required', 'string', 'min:1', 'max:255'],
                    'email' => ['required', 'email', 'unique:users,email,'.$this->id],
                    'phone' => ['required', 'unique:users,phone,'.$this->id, 'regex:/^7([0-9]*)$/', 'max:11'],
                    'password' => ['required', 'string', 'confirmed', 'min:8', 'max:32'],
                    'role' => ['required', 'string', 'in:'.User::ADMIN.','.User::USER],
                    'avatar' => ['required', 'image'],
                    'tips' => ['nullable', 'string', 'max:255'],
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
