<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\GovernmentService;
use App\Models\Admin\GovernmentCategory;

class GovernmentServiceCategory extends Model
{
    //use HasFactory;

    protected $table ='government_service_category';

    protected $fillable = [ 'id', 'government_service_id', 'government_category_id'];

    protected $with = ['governmentCategory'];

    public function governmentService()
    {
        return $this->belongsTo(GovernmentService::class, 'government_service_id');
    }

    public function governmentCategory()
    {
        return $this->belongsTo(GovernmentCategory::class, 'government_category_id');
    }

}
