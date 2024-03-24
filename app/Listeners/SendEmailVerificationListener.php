<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class SendEmailVerificationListener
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
        $url = config('app.admin_url') . URL::temporarySignedRoute(
            'confirmation.email',
            Carbon::now()->addDay(),
            [
                'id' => $event->user->getKey(),
                'hash' => sha1($event->user->getEmailForVerification()),
            ],
            false
        );

        Notification::send($event->user, new \App\Notifications\EmailVerificationNotification($url));
    }
}
