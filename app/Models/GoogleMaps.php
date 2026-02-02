<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoogleMaps extends Model
{
    //use HasFactory;
    protected $table = 'google_maps';
    protected $fillable = ['user_id','business_id','latitude','longitude'];
}
