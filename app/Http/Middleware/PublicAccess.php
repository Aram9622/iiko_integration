<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;

class PublicAccess
{
    public function handle(Request $request, Closure $next)
    {
        if(!$request->table->project->isCafeType())
        {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('projects.messages.other_type')),
            ])->setStatusCode(403);
        }

        if(!$request->table->isActive())
        {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('tables.messages.disabled')),
            ])->setStatusCode(403);
        }

        if(!$request->table->project->isActive())
        {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error(__('projects.messages.disabled')),
            ])->setStatusCode(403);
        }

        if(!$request->table->project->hasActiveSubscription())
        {
            return response()->json([
                'success' => false,
                'message' => ResponseHelper::error('У проекта нет активного тарифного плана'),
            ])->setStatusCode(403);
        }

        return $next($request);
    }
}
