<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Business;

class BusinessPostalAddress extends Model
{
    //use HasFactory;
    protected $table = 'business_postal_addresses';
    protected $fillable = ['business_id','box_name','box_location'];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }
}
