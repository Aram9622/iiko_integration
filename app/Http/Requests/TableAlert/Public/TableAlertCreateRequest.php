<?php

namespace App\Http\Requests\TableAlert\Public;

use App\Helpers\ResponseHelper;
use App\Http\Requests\BaseRequest;
use App\Models\TableAlert;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class TableAlertCreateRequest extends BaseRequest
{
    public function authorize()
    {
        return $this->table->project->isAllowCallWaiter();
    }

    public function rules()
    {
        return [
            'type' => ['required', 'string', Rule::in([TableAlert::TYPE_CALL, TableAlert::TYPE_BILL])],
            'comment' => ['nullable', 'string', 'min:1', 'max:255'],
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
            'message' => ResponseHelper::error('Ошибка'),
        ])->setStatusCode(403));
    }
}
