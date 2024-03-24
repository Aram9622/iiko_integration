<?php

namespace App\Listeners;

use App\Events\ProjectCreatedEvent;

class ProjectSettingsCreateListener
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
     * @param  ProjectCreatedEvent $event
     * @return void
     */
    public function handle(ProjectCreatedEvent $event)
    {
        $event->project->settings()->create();
    }
}
