<?php

namespace App\Http\Requests\OrderDishe\Public;

use App\Helpers\ResponseHelper;
use App\Rules\DishesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class OrderDisheRequest extends FormRequest
{
    public function authorize()
    {
        return $this->table->currentOrder->canUpdate();
    }

    public function rules()
    {
        return [
            'dishes' => ['required', 'array', 'min:1', new DishesRule($this->table->project, $this->table->currentOrder)],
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

    public function failedAuthorization() {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => ResponseHelper::error(__('orders.messages.update.denied')),
        ])->setStatusCode(403));
    }
}
