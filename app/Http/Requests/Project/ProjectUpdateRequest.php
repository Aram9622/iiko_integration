<?php

namespace App\Http\Requests\Project;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * @property Project $project
 */
class ProjectUpdateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => ['string', 'min:1', 'max:255'],
            'alias' => [
                Rule::excludeIf(!$this->project->isCafeType()),
                'string',
                'min:3',
                'max:32',
                'not_regex:/^id\d+$/',
                'regex:/^[a-z0-9_]+$/',
                'unique:projects,alias,'.$this->project->id,
            ],
            'logo' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:10240'],
            'cover' => [
                Rule::excludeIf(!$this->project->isPointType()),
                'nullable',
                'image',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:10240',
            ],
            'active' => ['boolean'],
            'tips' => ['nullable', 'string', 'max:255'],
            'time_zone' => ['string', Rule::in(array_values(Project::TIMEZONES))],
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
