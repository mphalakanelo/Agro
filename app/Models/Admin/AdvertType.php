<?php

namespace App\Models\Admin;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvertType extends Model
{
    //use HasFactory;
    protected $table = 'advert_types';

    protected $fillable = ['width','height','web_page','pricing','expires_after'];
}
