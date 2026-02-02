<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use PhpParser\Node\Stmt\Return_;

class SendWelcomeEmailListener implements ShouldQueue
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
     * @param  UserRegistered  $event
     * @return void
     */
    public function handle(UserRegistered $event)
    {
        //
         // dd($event->user);
         //$emailContent = 'Welcome To Bostswna  Services, Thank you for signing up';

       Mail::to('pako@solidcareservices.com')->send(new WelcomeEmail($event->user));

    }
}
