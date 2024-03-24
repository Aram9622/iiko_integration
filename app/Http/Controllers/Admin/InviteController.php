<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Invite\InviteCreateRequest;
use App\Http\Resources\InviteResource;
use App\Models\Invite;
use App\Models\Project;

class InviteController extends BaseController
{
    public function show(Project $project, Invite $invite)
    {
        return $this->baseJson(data: new InviteResource($invite));
    }

    public function create(InviteCreateRequest $request, Project $project)
    {
        $invite = $project->invites()->create([...$request->validated(), ...$request->only(['user_id'])]);

        event(new \App\Events\InviteCreateEvent($invite));

        return $this->baseJson(message: ResponseHelper::success(__('invites.messages.created')), status: 201);
    }

    public function destroy(Project $project, Invite $invite)
    {
        $invite->delete();

        return $this->baseJson(message: ResponseHelper::success(__('invites.messages.deleted')));
    }

    public function getAll(Project $project)
    {
        return InviteResource::collection($project->invites()->with('user')->orderBy('id', 'desc')->paginate(request('limit', 10)));
    }
}
