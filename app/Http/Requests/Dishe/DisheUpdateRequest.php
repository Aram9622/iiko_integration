<?php

namespace App\Http\Requests\Dishe;

use App\Http\Requests\BaseRequest;
use App\Models\Dishe;
use App\Rules\DisheSizesRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * @property Dishe $dishe
 */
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
            'photo' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:10240'],
            'order' => ['numeric', 'min:0', 'max:32767'],
            'active' => ['boolean'],
            'sizes' => [
                'bail',
                'array',
                'size:' . $this->dishe->sizes()->count(),
                new DisheSizesRule,
            ],
            'sizes.*.id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('dishe_sizes', 'id')
                    ->where('dishe_id', $this->dishe->id),
            ],
            'sizes.*.name' => [
                Rule::requiredIf(fn() => count($this->sizes) > 1),
                'string',
                'max:255',
            ],
            'sizes.*.price' => ['required', 'between:0,' . config('app.max_size_price')],
            'sizes.*.quantity' => ['nullable', 'integer', 'between:0,65535'],
            'sizes.*.weight' => ['nullable', 'numeric', 'between:0,32767'],
            'sizes.*.kcal' => ['nullable', 'numeric', 'between:0,32767'],
            'sizes.*.proteins' => ['nullable', 'numeric', 'between:0,32767'],
            'sizes.*.fats' => ['nullable', 'numeric', 'between:0,32767'],
            'sizes.*.carbohydrates' => ['nullable', 'numeric', 'between:0,32767'],
            'sizes.*.is_default' => ['boolean'],
            'sizes.*.order' => ['numeric', 'min:0', 'max:32767'],
            'sizes.*.active' => ['boolean'],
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
