<?php

namespace App\Listeners;

use App\Events\LoginLogs;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Browser;
use Victorybiz\GeoIPLocation\GeoIPLocation;

class StoreUserLoginLogs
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
     * @param  LoginLogs  $event
     * @return void
     */
    public function handle(LoginLogs $event)
    {
        $current_timestamp = Carbon::now()->toDateTimeString();

        $userinfo = $event->user;
        $user_id = $userinfo->id;
        $browserName = Browser::browserName();
        $operatingSystemName = Browser::platformName();
        $field = $event->field;
        $geoip = new GeoIPLocation([
            'ip' => null, // Set IP.  Default is NULL, will be auto set by the package
            'baseCurrency' => 'BPW', // Set base currency for exchange rate. Default is USD
        ]);
        $ip_address = $geoip->getIP();
        $city = $geoip->getCity();

        $saveLog = DB::table('user_login_logs')->insert(
            ['user_id' => $user_id,'auth_field' => $field, 'ip_address' => $ip_address, 'operating_system_name'=> $operatingSystemName, 'browser_name'=> $browserName, 'location'=> $city, 'created_at' => $current_timestamp, 'updated_at' => $current_timestamp]
        );
        return $saveLog;
    }
}
