<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessRating extends Model
{
    use HasFactory;

    protected $table = 'business_rating';

    protected $fillable = ['first_name','rating','email','text','business_id','created_at','updated_at'];

    public function business(){

        return $this->belongsTo(Business::class, 'business_id');
    }
}
