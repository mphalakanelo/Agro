<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Business;
use App\Models\User;
use App\Models\Admin\SubCategory;
use Illuminate\Database\Eloquent\Relations\HasOne;



class Promotions extends Model
{
    //use HasFactory;
    protected $table = 'promotions';

    protected $fillable = ['user_id','business_id','image','validity'];

    protected $dates = ['created_at', 'updated_at' ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function business(){
        return $this->belongsTo(Business::class, 'business_id');
    }

     /**
     * Get the profile for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function promotionsImage() : HasOne
    {
        return $this->hasOne(PromotionsImages::class)->select('id','image');

    }

}

