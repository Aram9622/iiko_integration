<?php

namespace App\Notifications\Websocket\Admin;

use App\Channels\WebSocketChannel;
use App\Models\Project;
use App\Models\TableAlert;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectAlertCreationNotification extends Notification
{
    use Queueable;

    public TableAlert $tableAlert;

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
    public function via(Project $notifiable)
    {
        return [WebSocketChannel::class];
    }

    public function toWebSocket(Project $notifiable)
    {
        return [
           'tableAlert' => $this->tableAlert,
        ];
    }

    public function getSid(Project $notifiable)
    {
        return 'admin.project.alert.creation.' . $notifiable->id;
    }
}
