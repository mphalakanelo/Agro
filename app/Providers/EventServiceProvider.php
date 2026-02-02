<?php

namespace App\Providers;


use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use App\Events\LoginLogs;
use App\Listeners\StoreUserLoginLogs;
use App\Events\FailedLoginAttempt;
use App\Events\FailedRegistrationAttempt;
use App\Listeners\StoreFailedLoginAttempt;
use App\Listeners\StoreFailedRegistrationAttempt;
use App\Services\EmailLogger;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
       MessageSending::class => [
            EmailLogger::class,
        ],
        LoginLogs::class => [
            StoreUserLoginLogs::class,
        ],
        FailedLoginAttempt::class =>[
            StoreFailedLoginAttempt::class,
        ],
        //user registration
        FailedRegistrationAttempt::class=>[
            StoreFailedRegistrationAttempt::class,
        ]
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
