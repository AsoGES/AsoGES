<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\Login;
use App\Listeners;
use App\Listeners\Notifications;
class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        /*Registered::class => [
            SendEmailVerificationNotification::class,
            
        ],*/
        Login\LoggedUser::class=>[
            Listeners\SetDataInSession::class,
            Notifications\EmailDispatcher::class,
        ],
        Login\LoggoutUser::class=>[
            Listeners\SetDataInSession::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot(){
        parent::boot();
        //
    }
}
