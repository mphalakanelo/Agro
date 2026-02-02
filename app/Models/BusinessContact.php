<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Business;
use App\Models\BusinessAddress;


class BusinessContact extends Model
{
    //use HasFactory;
    protected $table = 'business_contacts';

    protected $fillable = [ 'business_id','business_address_id','primary_email','secondary_email','primary_cellphone',
                            'secondary_cellphone','primary_landline','secondary_landline'];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function address()
    {
        return $this->belongsTo(BusinessAddress::class, 'business_address_id','id');
    }

}
