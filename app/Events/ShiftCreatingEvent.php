<?php

namespace App\Events;

use App\Models\Shift;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ShiftCreatingEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Shift $shift
    ) {}
}
