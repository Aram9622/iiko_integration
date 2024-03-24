<?php

namespace App\Notifications\Websocket\Admin;

use App\Channels\WebSocketChannel;
use App\Models\Order;
use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectOrderUpdateNotification extends Notification
{
    use Queueable;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via(Project $notifiable)
    {
        return [WebSocketChannel::class];
    }

    public function toWebSocket(Project $notifiable)
    {
        return [
           'order' => $this->order,
        ];
    }

    public function getSid(Project $notifiable)
    {
        return 'admin.project.order.update.' . $notifiable->id;
    }
}
