<?php

namespace App\Http\Middleware;

use App\Helpers\ResponseHelper;
use Closure;
use Illuminate\Http\Request;

class ShiftCloseAccess
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->project->orders()->active()->exists()) {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('shifts.messages.close.has_active_orders')),
            ])->setStatusCode(403);
        }

        return $next($request);
    }
}
