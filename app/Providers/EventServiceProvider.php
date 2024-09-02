<?php

namespace App\Providers;

use App\Events\EmailConfirmationEvent;
use App\Events\IikoApiTokenIssuedEvent;
use App\Events\OrderCreatingEvent;
use App\Events\OrderUpdatedEvent;
use App\Events\OrderUpdatingEvent;
use App\Events\ProjectCreatedEvent;
use App\Events\ProjectDeletedEvent;
use App\Events\ShiftCreatingEvent;
use App\Events\TableAlertCreatedEvent;
use App\Events\TableAlertUpdatedEvent;
use App\Listeners\OrderCreatingListener;
use App\Listeners\OrderUpdatedListener;
use App\Listeners\OrderUpdatingListener;
use App\Listeners\ProjectSettingsCreateListener;
use App\Listeners\ProjectSlugListener;
use App\Listeners\ProjectTariffCreateListener;
use App\Listeners\ProjectTariffDeleteListener;
use App\Listeners\SendEmailVerificationListener;
use App\Listeners\ShiftCreatingListener;
use App\Listeners\TableAlertCreatedListener;
use App\Listeners\TableAlertUpdatedListener;
use App\Listeners\UpdateIikoIntegrationTokenListener;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;


class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        'Illuminate\Auth\Events\Registered' => [
            //\Illuminate\Auth\Listeners\SendEmailVerificationNotification::class,
            'App\Listeners\SendEmailVerificationListener',
        ],
        'App\Events\InviteCreateEvent' => [
            'App\Listeners\SendEmailInviteListener',
        ],
        'App\Events\UserRegisteredByInviteEvent' => [
            'App\Listeners\SendEmailInviterListener',
        ],
        'App\Events\EmployeeDestroyEvent' => [
            'App\Listeners\SendEmailEmployeeDestroyListener',
        ],
        'App\Events\EmployeeCreatedEvent' => [
            'App\Listeners\SendEmailEmployeeLoginListener',
        ],
        'Laravel\Passport\Events\AccessTokenCreated' => [
            'App\Listeners\RevokeOldTokens',
        ],
        'Laravel\Passport\Events\RefreshTokenCreated' => [
            // 'App\Listeners\PruneOldTokens',
        ],
        ProjectCreatedEvent::class => [
            // TODO: рассмотреть добавление ProjectCreateListener
            // совместить все слушатели в одном
            ProjectSlugListener::class,
            ProjectSettingsCreateListener::class,
            ProjectTariffCreateListener::class,
        ],
        ProjectDeletedEvent::class => [
            ProjectTariffDeleteListener::class,
        ],
        OrderCreatingEvent::class => [
            OrderCreatingListener::class,
        ],
        OrderUpdatedEvent::class => [
            OrderUpdatedListener::class,
        ],
        OrderUpdatingEvent::class => [
            OrderUpdatingListener::class,
        ],
        EmailConfirmationEvent::class => [
            SendEmailVerificationListener::class,
        ],
        TableAlertCreatedEvent::class => [
            TableAlertCreatedListener::class,
        ],
        TableAlertUpdatedEvent::class => [
            TableAlertUpdatedListener::class,
        ],
        IikoApiTokenIssuedEvent::class => [
            UpdateIikoIntegrationTokenListener::class,
        ],
        ShiftCreatingEvent::class => [
            ShiftCreatingListener::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //Event::listen(
            //\Illuminate\Auth\Events\Registered::class,
            //\Laravel\Passport\Events\AccessTokenCreated::class
        //);
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
