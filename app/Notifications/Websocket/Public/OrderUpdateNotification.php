<?php

namespace App\Notifications\Websocket\Public;

use App\Channels\WebSocketChannel;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderUpdateNotification extends Notification
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via(Order $notifiable)
    {
        return [WebSocketChannel::class];
    }

    public function toWebSocket(Order $notifiable)
    {
        return [
           'order' => $notifiable,
        ];
    }

    public function getSid(Order $notifiable)
    {
        return 'public.order.update.' . $notifiable->id;
    }
}
