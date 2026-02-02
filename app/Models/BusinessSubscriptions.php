<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessSubscriptions extends Model
{
    //use HasFactory;
    protected $table ='business_subscriptions';
    protected $fillable =['business_id','subscriptions_packages_id'];
}
