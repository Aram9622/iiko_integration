<?php

namespace App\Http\Requests\Project;

use App\Models\Project;
use App\Services\PaymentService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * @property Project $project
 */
class ProjectSettingsRequest extends FormRequest
{
    public function rules()
    {
        return [
            'sector' => ['numeric'],
            'signature' => ['string', 'min:1', 'max:64'],
            'tax' => ['numeric', Rule::in(array_values(PaymentService::VAT_RATES))],
            'taxation_system' => ['numeric', Rule::in(array_values(PaymentService::TAX_SYSTEMS))],
            'show_call_waiter' => [
                Rule::excludeIf(fn() => $this->project->isPointType()),
                'boolean',
            ],
            'show_tips' => ['boolean'],
            'online_payment' => ['boolean', function($attribute, $value, $fail) {
                if (!$this->project->isActiveDynamicTariff()) {
                    $fail('Для включения оплаты должен быть подключен эквайринг');
                }
            }],
            'online_order' => ['boolean'],
            # 'prepayment' => ['boolean'],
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
