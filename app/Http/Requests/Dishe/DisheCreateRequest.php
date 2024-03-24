<?php

namespace App\Http\Requests\Dishe;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class DisheCreateRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'category_id' => [
                'required',
                'numeric',
                Rule::exists('categories', 'id')->where(function ($query) {
                    # проверка принадлежности активной неудаленной категории и блюда к одному меню
                    return $query->where('menu_id', $this->menu->id)->where('active', 1)->whereNull('deleted_at');
                }),
            ],
            'name' => ['required', 'string', 'min:1', 'max:255'],
            'description' => ['string', 'min:1', 'max:1000'],
            'price' => ['required', 'between:0,150000'],
            # TODO: nullable нужен при создании позиции на FE
            # кейс: добавить изображение, затем сразу удалить, на BE уйдет пустая строка ~ nullable
            'photo' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:10240'],
            'weight' => ['numeric', 'between:0,32767'],
            'kcal' => ['numeric', 'between:0,32767'],
            'proteins' => ['numeric', 'between:0,32767'],
            'fats' => ['numeric', 'between:0,32767'],
            'carbohydrates' => ['numeric', 'between:0,32767'],
            'order' => ['numeric', 'min:0', 'max:32767'],
        ];

        return $rules;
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
