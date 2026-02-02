<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Enquiries;
use Illuminate\Database\Eloquent\Relations\HasMany;


class EnquiryType extends Model
{
    //use HasFactory;

    protected $table ='enquiry_type';

    protected $fillable = [ 'user_id', 'name', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
     /**
     * Get all of the enquiries for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function enquiry() : HasMany
    {
        return $this->hasMany(Enquiries::class)->latest();
    }
}
