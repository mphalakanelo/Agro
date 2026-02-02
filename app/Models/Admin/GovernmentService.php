<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\GovernmentServiceCategory;
use App\Models\Admin\GovernmentServiceAddress;
use App\Models\Admin\GovernmentContactInformation;
use App\Models\Admin\GovernmentOperatingHours;
use App\Models\Admin\GovernmentCategory;

class GovernmentService extends Model
{
    //use HasFactory;

    protected $table ='government_service';

    protected $fillable = [ 'id', 'name','user_id'];

    public function governmentServiceCategory()
    {
        return $this->hasMany(GovernmentServiceCategory::class, 'government_service_id');
    }

    public function governmentServiceAddress()
    {
        return $this->hasOne(GovernmentServiceAddress::class,'government_service_id' );
    }

    public function governmentserviceContactInformation(){
        return $this->hasone(GovernmentContactInformation::class,'government_service_id');
    }
    public function governmentServiceOperatingHours(){
        return $this->hasMany(GovernmentOperatingHours::class,'government_service_id');
    }

    public function remove(){
        $this->governmentServiceCategory()->delete();
        $this->governmentServiceAddress()->delete();
        $this->governmentserviceContactInformation()->delete();
        $this->governmentServiceOperatingHours()->delete();
        return parent::delete();

   }

}


