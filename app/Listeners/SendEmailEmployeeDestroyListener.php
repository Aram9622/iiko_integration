<?php

namespace App\Listeners;

class SendEmailEmployeeDestroyListener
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
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $event->user->notify(new \App\Notifications\EmailEmployeeDestroyNotification($event->project));
    }
}
