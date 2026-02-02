<?php

namespace App\Models;

use App\Models\Admin\EnquiryType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiries extends Model
{
    //use HasFactory;

    protected $table ='enquiries';

    protected $fillable =['firstname','lastname','email','subject','message','status','enquiry_type_id'];

    public function enquiryType(){
        return $this->belongsTo(EnquiryType::class, 'enquiry_type_id');
    }

}
