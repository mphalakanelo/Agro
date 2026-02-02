<?php

namespace App\Models\Admin;

#use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlaggedEmails extends Model
{
    #use HasFactory;

    protected $table ='flagged_email_addresses';

    protected $fillable = [ 'email_address'];

     /**
     * Store the email log to the Database and return the object.
     *
     * @param array $attributes
     * @return Model
     */

}
