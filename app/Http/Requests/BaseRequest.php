<?php

namespace App\Http\Requests;

use App\Helpers\ResponseHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class BaseRequest extends FormRequest
{
    public function useEmptyFieldException() {
        return true;
    }

    # переопределение метода трейта ValidatesWhenResolvedTrait
    public function validateResolved()
    {
        # если использовать collect без ключей, то игнорируются поля с бинарными данными
        $keys = array_keys($this->rules());
        $originalRequestFields = $this->collect(array_values($keys));

        $this->prepareForValidation();

        if (!$this->passesAuthorization()) {
            $this->failedAuthorization();
        }

        $instance = $this->getValidatorInstance();

        if ($this->useEmptyFieldException()) {
            if (!$originalRequestFields->hasAny($keys)) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'message' => ResponseHelper::error('Нет полей для обновления'),
                ])->setStatusCode(400));
            }
        }

        if ($instance->fails()) {
            $this->failedValidation($instance);
        }

        $this->passedValidation();
    }
}
