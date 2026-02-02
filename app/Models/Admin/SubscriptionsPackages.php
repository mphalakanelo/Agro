<?php

namespace App\Models\Admin;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionsPackages extends Model
{
    //use HasFactory;
    protected $table = 'subscriptions_packages';
    protected $fillable =['name','pricing','expires_after'];
}
