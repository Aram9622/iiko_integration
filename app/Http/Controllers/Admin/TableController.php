<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Table\TableCreateRequest;
use App\Http\Requests\Table\TableUpdateRequest;
use App\Http\Resources\TableResource;
use App\Models\Project;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends BaseController
{
    public function show(Project $project, Table $table)
    {
        return $this->baseJson(data: new TableResource($table));
    }

    public function create(TableCreateRequest $request, Project $project)
    {
        $project->tables()->create($request->only(['name', 'uuid']));

        return $this->baseJson(message: ResponseHelper::success(__('tables.messages.created')), status: 201);
    }

    public function update(TableUpdateRequest $request, Project $project, Table $table)
    {
        $table->fill($request->validated());
        $table->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('tables.messages.updated')));
    }

    public function destroy(Project $project, Table $table)
    {
        $table->delete();

        return $this->baseJson(message: ResponseHelper::success(__('tables.messages.deleted')));
    }

    public function getAll(Request $request, Project $project)
    {
        $tables = $project->tables()
            ->Filter($request->only(['active', 'status', 'free', 'q']))
            ->orderBy('id', 'desc')
            ->paginate(request('limit', 10));

        return TableResource::collection($tables);
    }
}
