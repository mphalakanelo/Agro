<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Category;
use App\Models\Admin\SubCategory;
use App\Models\Business;

class BusinessSubCategory extends Model
{
    //use HasFactory;

    protected $table="business_sub_categories";

    protected $fillable = [ 'business_id', 'category_id','sub_category_id'];


}
