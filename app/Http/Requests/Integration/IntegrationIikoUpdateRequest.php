<?php

namespace App\Http\Requests\Integration;

use App\Http\Requests\BaseRequest;

class IntegrationIikoUpdateRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'string|min:1|max:100',
            'api_key' => 'string|min:4|max:255|unique:integration_iiko,api_key',
        ];
    }
}
