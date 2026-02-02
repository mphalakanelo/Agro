<?php

namespace App\Listeners;

use App\Events\FailedRegistrationAttempt;
use App\Notifications\NewUser;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use Notification;


class StoreFailedRegistrationAttempt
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
     * @param  FailedRegistrationAttempt  $event
     * @return void
     */
    public function handle(FailedRegistrationAttempt $event)
    {
        //
        $current_timestamp = Carbon::now()->toDateTimeString();

        $browserName = Browser::browserName();
        $operatingSystemName = Browser::platformName();
        $field = $event->field;
        $geoip = new GeoIPLocation([
            'ip' => null, // Set IP.  Default is NULL, will be auto set by the package
            'baseCurrency' => 'BPW', // Set base currency for exchange rate. Default is USD
        ]);
        $ip_address = $geoip->getIP();
        $city = $geoip->getCity();

        $saveRegistrationAttempt = DB::table('registration_failed_attempt')->insert(
            ['auth_field' => $field, 'ip_address' => $ip_address, 'operating_system_name'=> $operatingSystemName, 'browser_name'=> $browserName, 'location'=> $city, 'created_at' => $current_timestamp, 'updated_at' => $current_timestamp]
        );

        //Notification::route('slack','https://hooks.slack.com/services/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')->notify(new NewUser($field,$ip_address,$city,$browserName));


        return $saveRegistrationAttempt;

    }
}
