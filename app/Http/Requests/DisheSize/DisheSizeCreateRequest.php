<?php

namespace App\Http\Requests\DisheSize;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DisheSizeCreateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => ['string', 'max:255'],
            'price' => ['required', 'between:0,' . config('app.max_size_price')],
            'weight' => ['numeric', 'between:0,32767'],
            'kcal' => ['numeric', 'between:0,32767'],
            'proteins' => ['numeric', 'between:0,32767'],
            'fats' => ['numeric', 'between:0,32767'],
            'carbohydrates' => ['numeric', 'between:0,32767'],
            'is_default' => ['boolean'],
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
