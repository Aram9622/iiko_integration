<?php

namespace App\Notifications\Websocket\Admin;

use App\Channels\WebSocketChannel;
use App\Models\TableAlert;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdminAlertNotification extends Notification
{
    use Queueable;

    public $tableAlert;

    public function __construct(TableAlert $tableAlert)
    {
        $this->tableAlert = $tableAlert;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [WebSocketChannel::class];
    }

    public function toWebSocket($notifiable)
    {
        return [
           'user' => $this->tableAlert->table->currentOrder?->user,
           'table' => $this->tableAlert->table,
           'tableAlert' => $this->tableAlert,
        ];
    }

    public function getSid($notifiable)
    {
        return 'admin.user.alert.update.'.$notifiable->id;
    }
}
