<?php

namespace App\Events;

use App\Models\TableAlert;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TableAlertCreatedEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public TableAlert $tableAlert;

    public function __construct(TableAlert $tableAlert)
    {
        $this->tableAlert = $tableAlert;
    }
}
