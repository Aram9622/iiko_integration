<?php

namespace App\Http\Middleware;

use App\Helpers\ResponseHelper;
use Closure;
use Illuminate\Http\Request;

class ProjectTableAccess
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->project->isPointType()) {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('tables.messages.point')),
            ])->setStatusCode(403);
        }

        return $next($request);
    }
}
