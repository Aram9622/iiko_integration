<?php

namespace App\Http\Middleware;

use App\Helpers\ResponseHelper;
use Closure;
use Illuminate\Http\Request;

class IikoTerminalAccess
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->project->integration()->doesntExist()) {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('iiko_terminals.messages.integration')),
            ])->setStatusCode(403);
        }

        return $next($request);
    }
}
