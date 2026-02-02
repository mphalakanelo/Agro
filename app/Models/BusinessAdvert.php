<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Describes the type of Advert space the Business subcribes or pays for.
 */
class BusinessAdvert extends Model
{
    //use HasFactory;

    protected $table = 'business_adverts';
    protected $fillable =['user_id','business_id','advert_type_id'];
}
