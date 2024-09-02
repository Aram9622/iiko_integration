<?php

namespace App\Http\Requests\Shift;

use App\Helpers\ResponseHelper;
use App\Models\Project;
use App\Models\Shift;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * @property Project $project
 * @property Shift $shift
 */
class ShiftCloseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->shift->isActive();
    }

    public function rules(): array
    {
        return [];
    }

    public function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => ResponseHelper::error(__('shifts.messages.close.inactive')),
        ])->setStatusCode(403));
    }
}
