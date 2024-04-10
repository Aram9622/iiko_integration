<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\IikoTerminal\IikoTerminalUpdateRequest;
use App\Http\Resources\IikoTerminalResource;
use App\Models\IikoTerminal;
use App\Models\Project;

class IikoTerminalController extends BaseController
{
    public function update(IikoTerminalUpdateRequest $request, Project $project, IikoTerminal $iikoTerminal)
    {
        $fields = $request->validated();

        \DB::transaction(function() use ($project, $iikoTerminal, $fields) {
            $iikoTerminal->fill($fields)->saveOrFail();

            if ($iikoTerminal->type) {
                $project->iikoTerminals()
                    ->whereKeyNot($iikoTerminal->id)
                    ->where('type', $iikoTerminal->type)
                    ->update(['type' => null]);
            }
        });

        return $this->baseJson(message: ResponseHelper::success(__('iiko_terminals.messages.update.success')));
    }

    public function destroy(Project $project, IikoTerminal $iikoTerminal)
    {
        $iikoTerminal->delete();

        return $this->baseJson(message: ResponseHelper::success(__('iiko_terminals.messages.deleted')));
    }

    public function getAll(Project $project)
    {
        $terminals = $project->iikoTerminals()
            ->when(request('active'), function($query) {
                return $query->active();
            })
            ->orderBy('id', 'desc')
            ->paginate(request('limit', 10));

        return IikoTerminalResource::collection($terminals);
    }
}
