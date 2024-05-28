<?php

namespace App\Http\Requests\Order\Public;

use App\Helpers\ResponseHelper;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * @property Project $project
 */
class ProjectPointOrderPayRequest extends FormRequest
{
    public function authorize()
    {
        # проверяем, если ли активный динамический тариф
        # проверяем, включена ли онлайн оплата
        return $this->project->isActiveDynamicTariff() && $this->project->isOnlinePayment();
    }

    public function rules()
    {
        return [];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors' => $validator->errors(),
        ])->setStatusCode(400));
    }

    public function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => ResponseHelper::error(__('tariffs.messages.denied_pay')),
        ])->setStatusCode(403));
    }
}
