<?php

namespace App\Http\Requests\Dishe;

use App\Http\Requests\BaseRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class DisheUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'category_id' => [
                'numeric',
                Rule::exists('categories', 'id')->where(function ($query) {
                    # проверка принадлежности активной неудаленной категории и блюда к одному меню
                    return $query->where('menu_id', $this->menu->id)->where('active', 1)->whereNull('deleted_at');
                }),
            ],
            'name' => ['string', 'min:1', 'max:255'],
            'description' => ['nullable', 'string', 'min:1', 'max:1000'],
            'price' => ['numeric', 'between:0,150000'],
            'photo' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:10240'],
            'weight' => ['nullable', 'numeric', 'between:0,32767'],
            'kcal' => ['nullable', 'numeric', 'between:0,32767'],
            'proteins' => ['nullable', 'numeric', 'between:0,32767'],
            'fats' => ['nullable', 'numeric', 'between:0,32767'],
            'carbohydrates' => ['nullable', 'numeric', 'between:0,32767'],
            'order' => ['numeric', 'min:0', 'max:32767'],
            'active' => ['boolean'],
        ];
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
