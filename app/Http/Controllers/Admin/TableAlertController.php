<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\TableAlert\TableAlertUpdateRequest;
use App\Http\Resources\TableAlertResource;
use App\Models\Project;
use App\Models\TableAlert;

class TableAlertController extends BaseController
{
    public function update(TableAlertUpdateRequest $request, Project $project, TableAlert $tableAlert)
    {
        $params = $request->validated();

        if ($request->has('status')) {
            $params['status_changed_at'] = now();
        }

        $tableAlert->fill($params);
        $tableAlert->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('alerts.messages.update.success')));
    }

    public function getAll(Project $project)
    {
        # TODO-NEW:
        # Если ты admin - видишь необработанные всех employee
        # Если ты employee - видишь только свои
        $alerts = $project->alerts()
            ->when(request('statuses'), function($query, $statuses) {
                return $query->ByStatus($statuses);
            })
            ->orderBy('id', 'desc')
            ->paginate(request('limit', 10));

        return TableAlertResource::collection($alerts);
    }
}
