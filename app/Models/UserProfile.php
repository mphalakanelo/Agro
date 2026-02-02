<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class UserProfile extends Model
{
    protected $table ='user_profile';

    protected $fillable = ['user_id','profile_picture','uuid','firstname','lastname','nationality','date_of_birth','gender'];



    /**
     * Get the user that owns the UserProfile
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo;
     */
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
