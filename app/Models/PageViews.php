<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageViews extends Model
{
    //use HasFactory;
    protected $table = 'page_views';

    protected $fillable = ['business_id','ip_address','date_viewed',
                            'time_viewed_at','url','time_spent_on_the_page'];

    public function business(){

        return $this->belongsTo(Business::class, 'business_id');
    }
}
