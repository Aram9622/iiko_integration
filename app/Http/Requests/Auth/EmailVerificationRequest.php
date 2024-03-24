<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Auth\EmailVerificationRequest as EmailVerificationRequestBase;
use Illuminate\Http\Exceptions\HttpResponseException;

class EmailVerificationRequest extends EmailVerificationRequestBase
{
    public function failedAuthorization() {
        throw new HttpResponseException(response()->json([
            'errors' => 'Ошибка авторизации',
        ])->setStatusCode(401));
    }
}
