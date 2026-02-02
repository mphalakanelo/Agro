<?php

namespace App\Models\Admin;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class AdminNotification extends Model
{
    //use HasFactory;
    protected $table = 'admin_notifications';

    protected $fillable = ['user_id','content','title'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
