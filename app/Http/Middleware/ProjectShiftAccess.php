<?php

namespace App\Http\Middleware;

use App\Helpers\ResponseHelper;
use Closure;
use Illuminate\Http\Request;

class ProjectShiftAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->project->settings->online_order) {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('shifts.messages.no_online_order')),
            ])->setStatusCode(403);
        }

        return $next($request);
    }
}
