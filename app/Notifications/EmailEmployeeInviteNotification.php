<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;

class EmailEmployeeInviteNotification extends Notification
{
    use Queueable;

    private $url;

    public function __construct($id)
    {
        $this->url = URL::signedRoute('registerInvite', ['hash' => Crypt::encryptString($id)]);
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)->markdown('vendor/notifications/email', [
            'greeting' => 'Привет!',
            'actionText' => 'Принять',
            'actionUrl' => $this->url,
            'introLines' => [
                'Перейдите по ссылке для принятия приглашения',
            ],
            //'salutation' => $this->url,
            'displayableActionUrl' => 'Ссылка',
        ]);
    }

    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
