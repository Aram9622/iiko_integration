<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InviteCreateEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $invite;

    public function __construct($invite)
    {
        $this->invite = $invite;
    }
}
