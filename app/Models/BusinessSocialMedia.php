<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Business;

class BusinessSocialMedia extends Model
{
    //use HasFactory;

    protected $table = 'business_social_media';

    protected $fillable = ['business_id','website','facebook_url','twitter_url','instagram_url','linkedin_url','youtube_url'];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }
}
