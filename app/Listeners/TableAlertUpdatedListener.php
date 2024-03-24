<?php

namespace App\Listeners;

use App\Events\TableAlertUpdatedEvent;

class TableAlertUpdatedListener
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
     * @param  TableAlertUpdatedEvent  $event
     * @return void
     */
    public function handle(TableAlertUpdatedEvent $event)
    {
        $event->tableAlert->table->project->notify(new \App\Notifications\Websocket\Admin\ProjectAlertUpdateNotification($event->tableAlert));
    }
}
