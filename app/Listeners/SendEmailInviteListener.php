<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Notification;

class SendEmailInviteListener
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
        Notification::send($event->invite, new \App\Notifications\EmailEmployeeInviteNotification($event->invite->id));
    }
}
