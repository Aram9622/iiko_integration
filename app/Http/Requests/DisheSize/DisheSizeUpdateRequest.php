<?php

namespace App\Http\Requests\DisheSize;

use App\Http\Requests\BaseRequest;
use App\Models\DisheSize;
use App\Rules\DisheSizeActiveRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * @property DisheSize $size
 */
class DisheSizeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'name' => ['string', 'max:255'],
            'price' => ['between:0,' . config('app.max_size_price')],
            'quantity' => ['nullable', 'integer', 'between:0,65535'],
            'weight' => ['nullable', 'numeric', 'between:0,32767'],
            'kcal' => ['nullable', 'numeric', 'between:0,32767'],
            'proteins' => ['nullable', 'numeric', 'between:0,32767'],
            'fats' => ['nullable', 'numeric', 'between:0,32767'],
            'carbohydrates' => ['nullable', 'numeric', 'between:0,32767'],
            'is_default' => ['boolean'],
            'order' => ['numeric', 'min:0', 'max:32767'],
            'active' => [
                'boolean',
                new DisheSizeActiveRule($this->size),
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
