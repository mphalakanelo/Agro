<?php

namespace App\Models\Admin;

#use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLogins extends Model
{
    #use HasFactory;

    protected $table ='user_login_logs';

    protected $fillable = ['id','user_id','auth_field','ip_address','operating_system_name','browser_name','location'];

}
