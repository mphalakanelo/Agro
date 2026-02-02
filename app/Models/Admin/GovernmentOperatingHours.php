<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\GovernmentService;

class GovernmentOperatingHours extends Model
{
    //use HasFactory;

    protected $table ='government_operating_hours';

    protected $fillable = [ 'id', 'government_service_id', 'day_of_the_week','opening_hour','closing_hour'];

    protected $with = ['openDay'];

    public function governmentService()
    {
        return $this->belongsTo(GovernmentService::class, 'government_service_id');
    }

    public function openDay(){

        return $this->belongsTo(DaysOfTheWeek::class, 'day_of_the_week', 'id')->select('id','name');
    }

}

