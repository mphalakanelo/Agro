<?php

namespace App\Models\Admin;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Location extends Model
{
    protected $table ='locations';

    protected $fillable = [ 'user_id', 'name', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
