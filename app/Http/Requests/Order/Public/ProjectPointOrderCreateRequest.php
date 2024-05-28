<?php

namespace App\Http\Requests\Order\Public;

use App\Models\Project;
use App\Rules\OrderDisheSizesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * @property Project $project
 */
class ProjectPointOrderCreateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'dishe_sizes' => [
                'required',
                'array',
                'min:1',
                new OrderDisheSizesRule($this->project),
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
