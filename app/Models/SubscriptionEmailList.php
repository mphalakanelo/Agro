<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionEmailList extends Model
{
    //use HasFactory;

    protected $table = 'subscription_email_list';

    protected $fillable = [ 'email', 'status'];
}
