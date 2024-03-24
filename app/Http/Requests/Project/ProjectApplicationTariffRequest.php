<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Helpers\ResponseHelper;

class ProjectApplicationTariffRequest extends FormRequest
{
    public function authorize()
    {
        # запрещено, если есть активная заявка или уже подключен динамический тариф
        return !($this->project->hasTariffRequest() || $this->project->isActiveDynamicTariff());
    }

    public function rules()
    {
        return [];
    }

    public function failedAuthorization() {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => ResponseHelper::error('Запрещено, если есть активная заявка или уже подключен динамический тариф'),
        ])->setStatusCode(403));
    }
}
