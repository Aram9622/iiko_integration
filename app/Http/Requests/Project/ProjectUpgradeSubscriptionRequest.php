<?php

namespace App\Http\Requests\Project;

use App\Rules\TariffProjectRule;
use Illuminate\Foundation\Http\FormRequest;

class ProjectUpgradeSubscriptionRequest extends FormRequest
{
    public function rules()
    {
        return [
            'tariff_id' => [new TariffProjectRule($this->project, $this->tariff)],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'tariff_id' => $this->tariff->id,
        ]);
    }
}
