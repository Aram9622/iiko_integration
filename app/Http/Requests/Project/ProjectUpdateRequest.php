<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProjectUpdateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => ['string', 'min:1', 'max:255'],
            'alias' => ['string', 'min:3', 'max:32', 'not_regex:/^id\d+$/', 'regex:/^[a-z0-9_]+$/', 'unique:projects,alias,'.$this->project->id],
            'logo' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:10240'],
            'active' => ['boolean'],
            'tips' => ['nullable', 'string', 'max:255'],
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
