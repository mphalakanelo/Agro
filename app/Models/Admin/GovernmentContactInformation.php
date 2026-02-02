<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\GovernmentService;

class GovernmentContactInformation extends Model
{
    //use HasFactory;

    protected $table ='government_service_contact_information';

    protected $fillable = [ 'id', 'government_service_id', 'telephone','mail','postal_address'];

    public function governmentService()
    {
        return $this->belongsTo(GovernmentService::class, 'government_service_id');
    }
}
