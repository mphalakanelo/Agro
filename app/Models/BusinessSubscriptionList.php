<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessSubscriptionList extends Model
{
     //use HasFactory;

     protected $table ='business_subscription_email_list';
     protected $fillable =['business_subscription_email'];


}

