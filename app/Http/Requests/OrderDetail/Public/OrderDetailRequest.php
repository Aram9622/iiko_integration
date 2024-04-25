<?php

namespace App\Http\Requests\OrderDetail\Public;

use App\Helpers\ResponseHelper;
use App\Models\Table;
use App\Rules\OrderDisheSizesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

/**
 * @property Table $table
 */
class OrderDetailRequest extends FormRequest
{
    public function authorize()
    {
        return $this->table->currentOrder->canUpdate();
    }

    public function rules()
    {
        return [
            'dishe_sizes' => [
                'bail',
                'required',
                'array',
                'min:1',
                new OrderDisheSizesRule($this->table->project, $this->table->currentOrder),
            ],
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
