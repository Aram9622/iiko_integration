<?php

namespace App\Listeners;

use App\Events\OrderUpdatingEvent;
use App\Models\Order;
use App\Services\OrderService;

class OrderUpdatingListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  OrderUpdatingEvent $event
     * @return void
     */
    public function handle(OrderUpdatingEvent $event)
    {
        if (
            $event->order->isDirty('status') && 
            $event->order->status === Order::CANCEL &&
            $event->order->canReverseByCard()
        ) {
            resolve(OrderService::class)->reverse($event->order);
        }
    }
}
