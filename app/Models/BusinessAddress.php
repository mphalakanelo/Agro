<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Business;
use App\Models\BusinessContact;
use App\Models\BusinessOperatingHours;
use App\Models\Admin\Location;

class BusinessAddress extends Model
{
    //use HasFactory;
    protected $table = 'business_addresses';
    // code review 15-01-2021
    protected $fillable = ['business_id','location_id', 'street_name','plot_number',
                            'building_name','office_number'];


    protected $with = ['location'];

    public function location(){

        return $this->belongsTo(Location::class, 'location_id','id')->select('id','name');
    }

    public function business(){
        return $this->belongsTo(Business::class,'business_id','id');
    }

}
