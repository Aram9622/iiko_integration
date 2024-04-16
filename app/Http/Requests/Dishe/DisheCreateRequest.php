<?php

namespace App\Http\Requests\Dishe;

use App\Rules\DisheSizesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class DisheCreateRequest extends FormRequest
{
    public function rules()
    {
        return [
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
            # TODO: nullable нужен при создании позиции на FE
            # кейс: добавить изображение, затем сразу удалить, на BE уйдет пустая строка ~ nullable
            'photo' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:10240'],
            'order' => ['numeric', 'min:0', 'max:32767'],
            'sizes' => [
                'required',
                'array',
                'min:1',
                'max:' . config('app.max_sizes_per_dish'),
                new DisheSizesRule,
            ],
            'sizes.*.name' => [
                Rule::requiredIf(fn() => count($this->sizes) > 1),
                'string',
                'max:255',
            ],
            'sizes.*.price' => ['required', 'between:0,' . config('app.max_size_price')],
            'sizes.*.weight' => ['nullable', 'numeric', 'between:0,32767'],
            'sizes.*.kcal' => ['nullable', 'numeric', 'between:0,32767'],
            'sizes.*.proteins' => ['nullable', 'numeric', 'between:0,32767'],
            'sizes.*.fats' => ['nullable', 'numeric', 'between:0,32767'],
            'sizes.*.carbohydrates' => ['nullable', 'numeric', 'between:0,32767'],
            'sizes.*.is_default' => ['boolean'],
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
