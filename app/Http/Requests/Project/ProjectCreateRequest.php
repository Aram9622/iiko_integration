<?php

namespace App\Http\Requests\Project;

use App\Models\Project;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProjectCreateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'min:1', 'max:255'],
            'alias' => ['exclude_unless:type,' . Project::TYPES['CAFE'], 'string', 'min:3', 'max:32', 'not_regex:/^id\d+$/', 'regex:/^[a-z0-9_]+$/', 'unique:projects,alias'],
            'logo' => ['image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:10240'],
            'cover' => ['exclude_if:type,' . Project::TYPES['CAFE'], 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:10240'],
            'type' => ['numeric', Rule::in(array_values(Project::TYPES))],
            'integration_iiko_uuid' => ['required_with:integration_iiko_id', 'string', 'min:4', 'max:255'],
            'integration_iiko_id' => ['required_with:integration_iiko_uuid', 'numeric', 'exists:integration_iiko,id'],
            'tips' => ['string', 'max:255'],
            'time_zone' => ['required', 'string', Rule::in(array_values(Project::TIMEZONES))],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => request()->user()->id,
        ]);
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors' => $validator->errors(),
        ])->setStatusCode(400));
    }
}
