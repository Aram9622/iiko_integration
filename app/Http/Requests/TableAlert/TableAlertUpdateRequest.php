<?php

namespace App\Http\Requests\TableAlert;

use App\Helpers\ResponseHelper;
use App\Http\Requests\BaseRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class TableAlertUpdateRequest extends BaseRequest
{
    public function authorize()
    {
        return $this->tableAlert->canUpdate();
    }

    public function rules()
    {
        return [
            'table_id' => [
                'required',
                'numeric',
                Rule::exists('tables', 'id')->where(function ($query) {
                    # проверка принадлежности стола и уведомления к одному проекту
                    return $query->where('project_id', $this->project->id);
                }),
            ],
            'status' => [
                'string',
                function($attribute, $value, $fail) {
                    if (!$this->tableAlert->canChangeStatus($value)) {
                        return $fail(__('alerts.messages.update.status.denied'));
                    }
                }
            ],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'table_id' => $this->tableAlert->table_id,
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
            'message' => ResponseHelper::error(__('alerts.messages.update.denied')),
        ])->setStatusCode(403));
    }

    public function messages(): array
    {
        return [
            'table_id.exists' => 'Похоже, что уведомление не от вашего проекта',
        ];
    }
}
