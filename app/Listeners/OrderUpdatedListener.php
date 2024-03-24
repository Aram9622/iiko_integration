<?php

namespace App\Listeners;

use App\Events\OrderUpdatedEvent;
use App\Models\Order;
use App\Models\TableAlert;

class OrderUpdatedListener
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
     * @param  OrderUpdatedEvent $event
     * @return void
     */
    public function handle(OrderUpdatedEvent $event)
    {
        $changes = collect($event->order->getChanges());
        
        if ($changes->has('status')) {
            $this->statusChanged($event, $changes->get('status'));
        }

        # уведомление для обновления списка заказов
        $event->order->project->notify(new \App\Notifications\Websocket\Admin\ProjectOrderUpdateNotification($event->order));

        # уведомления для обновления конкретного заказа
        $event->order->notify(new \App\Notifications\Websocket\Admin\OrderUpdateNotification());
        $event->order->notify(new \App\Notifications\Websocket\Public\OrderUpdateNotification());
    }

    private function statusChanged($event, $status) {
        if ($status === Order::PAID) {
            if ($event->order->isPaymentByCash()) {
                $event->order->paid_at = now();
                # сохранение заказа без отправки событий
                $event->order->saveQuietly();
            }
        }

        if (in_array($status, [Order::CLOSE, Order::CANCEL])) {
            # отмена оповещений без отправки событий
            $event->order->table->alerts()->ByStatus([TableAlert::NEW])->update(['status' => TableAlert::CANCELED]);
        }
    }
}
