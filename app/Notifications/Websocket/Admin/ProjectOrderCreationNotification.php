<?php

namespace App\Notifications\Websocket\Admin;

use App\Channels\WebSocketChannel;
use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectOrderCreationNotification extends Notification
{
    use Queueable;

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
        return [];
    }

    public function getSid(Project $notifiable)
    {
        return 'admin.project.order.creation.' . $notifiable->id;
    }
}
