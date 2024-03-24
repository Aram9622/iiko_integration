<?php

namespace App\Listeners;

use App\Events\ProjectCreatedEvent;

class ProjectSlugListener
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
        if (!$event->project->alias) {
            $event->project->alias = "id{$event->project->id}";
            $event->project->save();
        }
    }
}
