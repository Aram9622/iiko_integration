<?php

namespace App\Http\Controllers;

class BaseController extends Controller
{
    protected string $syncPrefix = "sync";

    public function baseJson($success = true, $message = null, $data = null, $status = 200)
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $data,
        ], $status);
    }
}
