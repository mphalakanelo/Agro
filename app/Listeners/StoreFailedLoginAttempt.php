<?php

namespace App\Listeners;

use App\Events\FailedLoginAttempt;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Browser;
use Victorybiz\GeoIPLocation\GeoIPLocation;
use App\Notifications\MessageNotification;
//use NotificationNotification;

use Notification;


class StoreFailedLoginAttempt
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
     * @param  FailedLoginAttempt  $event
     * @return void
     */
    public function handle(FailedLoginAttempt $event)
    {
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

        $saveLogAttempt = DB::table('login_failed_attempt')->insert(
            ['auth_field' => $field, 'ip_address' => $ip_address, 'operating_system_name'=> $operatingSystemName, 'browser_name'=> $browserName, 'location'=> $city, 'created_at' => $current_timestamp, 'updated_at' => $current_timestamp]
        );

       // Notification::route('slack','https://hooks.slack.com/services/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')->notify(new MessageNotification($field,$ip_address,$city,$browserName));


        return $saveLogAttempt;


    }
}
