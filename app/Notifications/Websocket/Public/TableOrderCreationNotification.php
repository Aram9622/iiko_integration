<?php

namespace App\Notifications\Websocket\Public;

use App\Channels\WebSocketChannel;
use App\Models\Table;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TableOrderCreationNotification extends Notification
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via(Table $notifiable)
    {
        return [WebSocketChannel::class];
    }

    public function toWebSocket(Table $notifiable)
    {
        return [];
    }

    public function getSid(Table $notifiable)
    {
        return 'public.table.order.creation.' . $notifiable->uuid;
    }
}
