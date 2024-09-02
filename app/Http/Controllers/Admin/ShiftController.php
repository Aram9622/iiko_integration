<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Shift\ShiftCreateRequest;
use App\Http\Requests\Shift\ShiftCloseRequest;
use App\Http\Resources\ShiftResource;
use App\Models\Project;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Models\Shift;

class ShiftController extends BaseController
{
    public function show(Project $project, Shift $shift)
    {
        $shift->load([
            'openedByUser',
            'closedByUser',
        ]);

        return $this->baseJson(data: new ShiftResource($shift));
    }

    public function create(ShiftCreateRequest $request, Project $project)
    {
        $project->shifts()->create([
            'opened_by_user_id' => $request->user()->id,
        ]);

        return $this->baseJson(message: ResponseHelper::success(__('shifts.messages.created')), status: 201);
    }

    public function close(ShiftCloseRequest $request, Project $project, Shift $shift)
    {
        $shift->closed_at = now();
        $shift->closed_by_user_id = $request->user()->id;
        $shift->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('shifts.messages.closed')));
    }

    public function getAll(Project $project)
    {
        $orders = $project->shifts()
            ->with(['openedByUser', 'closedByUser'])
            ->orderBy('id', 'desc')
            ->paginate(request('limit', 10));

        return ShiftResource::collection($orders);
    }
}
