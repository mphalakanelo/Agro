<?php

namespace App\Models\Admin;

#use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    #use HasFactory;

    protected $table ='email_logs';

    protected $fillable = [ 'user_id','from', 'to','cc','bcc','subject','body','headers','attachments'];

     /**
     * Store the email log to the Database and return the object.
     *
     * @param array $attributes
     * @return Model
     */
    public static function storeLog(array $attributes) : Model{
        $emailLog = EmailLog::create([
            'sent_at' => $attributes['sent_at'],
            'from' =>  $attributes['from'],
            'to' =>  $attributes['to'],
            'cc' =>  $attributes['cc'],
            'bcc' =>  $attributes['bcc'],
            'subject' =>  $attributes['subject'],
            'body' =>  $attributes['body'],
            'headers' =>  $attributes['headers'],
            'attachments' =>  $attributes['attachments'],
        ]);

        return $emailLog;
    }
}
