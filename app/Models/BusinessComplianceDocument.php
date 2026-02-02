<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Business;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessComplianceDocument extends Model
{
    //use HasFactory;

    protected $table="business_compliance_document";

    protected $fillable = [ 'user_id', 'business_id','cipa_doc', 'affidavit','compliance','verification_status'];

    public function business(){
        return $this->belongsTo(Business::class, 'business_id');
    }
}
