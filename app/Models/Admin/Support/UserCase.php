<?php

namespace App\Models\Admin\Support;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\User;
use App\Models\Admin\Support\CaseColor;
use App\Models\Admin\Support\SupportCase;


class UserCase extends Model
{
    //use HasFactory;

    protected $table ='user_case';

    protected $fillable = [ 'user_id','case_id','created_at', 'updated_at'];

    public function supportCase()
    {
        return $this->belongsTo(SupportCase::class,'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
