<?php

namespace App\Models\Admin\Support;

#use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Admin\Support\SupportCase;

use App\Models\User;

class CaseMessage extends Model
{
    #use HasFactory;

    protected $table ='case_messages';

    protected $fillable = [ 'support_case_id','from','to', 'content'];

    public function supportCase()
    {
        return $this->belongsTo(SupportCase::class,'support_case_id', 'id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class,'from', 'id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'to' , 'id');
    }
}
