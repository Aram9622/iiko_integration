<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;

class PublicAccessPoint
{
    public function handle(Request $request, Closure $next)
    {
        if(!$request->project->isPointType())
        {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('projects.messages.other_type')),
            ])->setStatusCode(403);
        }

        if(!$request->project->isActive())
        {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('projects.messages.disabled')),
            ])->setStatusCode(403);
        }

        if(!$request->project->hasActiveSubscription())
        {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('projects.messages.no_active_tariff')),
            ])->setStatusCode(403);
        }

        return $next($request);
    }
}
