<?php

namespace App\Http\Requests\DisheSize;

use App\Http\Requests\BaseRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DisheSizeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'name' => ['string', 'max:255'],
            'price' => ['between:0,' . config('app.max_size_price')],
            'weight' => ['numeric', 'between:0,32767'],
            'kcal' => ['numeric', 'between:0,32767'],
            'proteins' => ['numeric', 'between:0,32767'],
            'fats' => ['numeric', 'between:0,32767'],
            'carbohydrates' => ['numeric', 'between:0,32767'],
            'is_default' => ['boolean'],
            'order' => ['numeric', 'min:0', 'max:32767'],
            'active' => ['boolean'],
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
