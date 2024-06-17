<?php

namespace App\Listeners;

use App\Events\OrderCreatingEvent;

class OrderCreatingListener
{
    public function handle(OrderCreatingEvent $event)
    {
        $nextOrderNumber = $event->order->project->orders()
            ->lockForUpdate()
            ->max('number') + 1;

        $event->order->number = $nextOrderNumber;
    }
}
