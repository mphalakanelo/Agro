<?php

namespace App\Models\Admin;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\GovernmentServiceCategory;
use App\Models\User;


class GovernmentCategory extends Model
{
    //use HasFactory;

    protected $table ='government_category';

    protected $fillable = [ 'id', 'name','user_id',];

    public function governmentServiceCategory()
    {
        return $this->hasMany(GovernmentServiceCategory::class, 'government_service_category_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
