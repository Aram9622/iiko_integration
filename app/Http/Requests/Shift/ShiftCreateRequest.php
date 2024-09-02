<?php

namespace App\Http\Requests\Shift;

use App\Helpers\ResponseHelper;
use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * @property Project $project
 */
class ShiftCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->project->activeShift()->doesntExist();
    }

    public function rules(): array
    {
        return [];
    }

    public function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => ResponseHelper::error(__('shifts.messages.create.active')),
        ])->setStatusCode(403));
    }
}
