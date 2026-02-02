<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\GovernmentService;

class GovernmentServiceAddress extends Model
{
    //use HasFactory;

    protected $table ='government_service_address';

    protected $fillable = [ 'id', 'plot_number', 'government_service_id','location_id','building_name','office_number'];

    public function governmentService()
    {
        return $this->belongsTo(GovernmentService::class, 'government_service_id');
    }
}
