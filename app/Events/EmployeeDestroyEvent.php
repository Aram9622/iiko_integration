<?php

namespace App\Events;

use App\Models\Project;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EmployeeDestroyEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;
    public $project;
    
    public function __construct(User $user, Project $project)
    {
        $this->user = $user;
        $this->project = $project;
    }
}
