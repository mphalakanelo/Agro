<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Promotions;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class PromotionsImages extends Model
{
    //use HasFactory;

    protected $table="promotions_image";
    protected $fillable = [ 'promotions_id', 'image'];

    public function promotions(){
        return $this->belongsTo(Promotions::class, 'promotions_id');
    }
}

