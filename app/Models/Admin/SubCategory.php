<?php

namespace App\Models\Admin;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Category;
use App\Models\Business;

class SubCategory extends Model
{
    protected $table = 'sub_categories';
    protected $fillable = [ 'user_id', 'category_id', 'name', 'status'];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id','id')->select('id','name');
    }

    public function business(){
        return $this->belongsToMany(Business::class,'business_categories');
    }

}
