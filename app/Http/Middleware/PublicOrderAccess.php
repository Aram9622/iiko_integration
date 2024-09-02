<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;

class PublicOrderAccess
{
    public function handle(Request $request, Closure $next)
    {
        if(!$request->table->project->hasActiveShift())
        {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('projects.messages.no_active_shift')),
            ])->setStatusCode(403);
        }

        return $next($request);
    }
}
