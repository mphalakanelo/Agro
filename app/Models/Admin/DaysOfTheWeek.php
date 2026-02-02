<?php

namespace App\Models\Admin;

#use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaysOfTheWeek extends Model
{
    #use HasFactory;

    protected $table ='days_of_the_week';

    protected $fillable = [ 'user_id', 'name', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

   
}
