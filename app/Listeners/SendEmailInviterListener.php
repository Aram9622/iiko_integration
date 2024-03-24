<?php

namespace App\Listeners;

class SendEmailInviterListener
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
        $event->invite->owner->notify(new \App\Notifications\EmailInviterNotification($event->invite));
    }
}
