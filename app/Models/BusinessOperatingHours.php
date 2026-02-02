<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Admin\DaysOfTheWeek;
use Illuminate\Database\Eloquent\Model;
use App\Models\BusinessAddress;
use DateTime;

class BusinessOperatingHours extends Model
{
   // use HasFactory;

   protected $table ='business_operating_hours';

   protected $fillable = ['business_id','business_address_id','day_of_week_id','opening_hours','closing_hours'];

   protected $with = ['workDay'];


    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id','id');
    }


    /**
     * Get the user associated with the BusinessOperatingHours
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function workDay(){

        return $this->belongsTo(DaysOfTheWeek::class, 'day_of_week_id', 'id')->select('id','name');
    }

    public static function openFrom($startTime){
        $currentTime = new DateTime('now');
        $formatedTime = new DateTime($startTime);
        $diff = date_diff($currentTime,$formatedTime);
        return $diff->format("%H:%I:%S");
    }

    public static function closesIn($closingTime){
        $currentTime = new DateTime('now');
        $formatedTime = new DateTime($closingTime);
        $diff = date_diff($formatedTime,$currentTime);
        return $diff->format("%H:%I:%S");
    }

    public static function convertStrTime($timeString){

        $time = strtotime($timeString);
        $formatedTime = date("H:i",$time);
        return $formatedTime;
    }

    public static function businessIsOpen(array $businessSchedule) {
        $status = FALSE;

        $openFrom = null;

        $closesIn = null;

        //get current East Coast US time
        $timeObject = new DateTime('Africa/Cairo');
        $daysOfTheWeek = DaysOfTheWeek::get(['id','name']);
        $timestamp = $timeObject->getTimeStamp();
        $currentTime = $timeObject->setTimestamp($timestamp)->format('H:i');

        // loop through time ranges for current day
        foreach ($businessSchedule as $schedule) {

            foreach ($daysOfTheWeek as $day) {
                # code...
                if($day->id == $schedule['day_of_week_id']){

                    if(is_string($schedule['opening_hours'])){

                       $openFrom =  self::openFrom($schedule['opening_hours']);
                       $closesIn = self::closesIn($schedule['closing_hours']);
                          // create time objects from start/end times and format as string (24hr AM/PM)
                        $startTimeStrToTime = self::convertStrTime($schedule['opening_hours']);
                        $endTimeStrToTime = self::convertStrTime($schedule['closing_hours']);
                        // check if current time is within the range
                        if (($startTimeStrToTime < $currentTime) && ($currentTime < $endTimeStrToTime)) {
                            $status = TRUE;
                            break;
                        }
                    }
                }
            }

        }
        return ['is_open' => $status, 'open_from' => $openFrom,'closes_in' => $closesIn];

    }


}
