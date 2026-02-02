<?php

namespace App\Models\Admin;

#use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLogs extends Model
{
    #use HasFactory;

    protected $table = 'sms_logs';

    protected $fillable = ['cellphone', 'sms_type','contents','message_id','status','user_id'];


    public function profile()
    {
        return $this->belongsTo(User::class, 'user_id', 'other_key');
    }

     /**
     * Store the sms log to the Database and return the object.
     *
     * @param array $attributes
     * @return Model
     */
    public static function storeLogs(array $attributes) : Model{
        $smsLogs = SmsLogs::create([
            'user_id' => $attributes['user_id'],
            'status' => $attributes['status'],
            'cellphone' => $attributes['cellphone'],
            'contents' => $attributes['contents'],
            'message_id' => $attributes['message_id'],
        ]);

        return $smsLogs;
    }
}
