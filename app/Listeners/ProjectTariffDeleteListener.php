<?php

namespace App\Listeners;

use App\Events\ProjectDeletedEvent;

class ProjectTariffDeleteListener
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
     * @param  ProjectDeletedEvent $event
     * @return void
     */
    public function handle(ProjectDeletedEvent $event)
    {
        $event->project->tariffs()->delete();
    }
}
