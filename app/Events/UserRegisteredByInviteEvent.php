<?php

namespace App\Events;

use App\Models\Invite;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserRegisteredByInviteEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $invite;
    
    public function __construct(Invite $invite)
    {
        $this->invite = $invite;
    }
}
