<?php

namespace App\Listeners;

use App\Events\TableAlertCreatedEvent;

class TableAlertCreatedListener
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
     * @param  TableAlertCreatedEvent  $event
     * @return void
     */
    public function handle(TableAlertCreatedEvent $event)
    {
        if ($event->tableAlert->table->currentOrder?->user) {
            $event->tableAlert->table->currentOrder->user->notify(new \App\Notifications\Websocket\Admin\EmployeeAlertNotification($event->tableAlert));
        }

        $event->tableAlert->table->project->users()->Admins()->each(function($admin) use ($event) {
            # исключаем администратора, который назначен на заказ, т. к. он уже получил уведомление
            if ($admin->id !== $event->tableAlert->table->currentOrder?->user->id) {
                $admin->notify(new \App\Notifications\Websocket\Admin\AdminAlertNotification($event->tableAlert));
            }
        });

        # уведомление для обновления списка оповещений
        $event->tableAlert->table->project->notify(new \App\Notifications\Websocket\Admin\ProjectAlertCreationNotification($event->tableAlert));
    }
}
