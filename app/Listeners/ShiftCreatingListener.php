<?php

namespace App\Listeners;

use App\Events\ShiftCreatingEvent;

class ShiftCreatingListener
{
    public function handle(ShiftCreatingEvent $event)
    {
        $nextShiftNumber = $event->shift->project->shifts()
            ->lockForUpdate()
            ->max('number') + 1;

        $event->shift->number = $nextShiftNumber;
    }
}
