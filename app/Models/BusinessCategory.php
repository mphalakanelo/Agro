<?php

namespace App\Models;

use App\Models\Admin\Category;
use App\Models\Business;
use Illuminate\Database\Eloquent\Model;

class BusinessCategory extends Model
{
    protected $table = 'business_categories';

    protected $fillable = [ 'business_id', 'category_id'];

    public function business(){
        return $this->belongsTo(Business::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

}
