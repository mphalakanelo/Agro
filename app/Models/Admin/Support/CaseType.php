<?php

namespace App\Models\Admin\Support;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\User;
use App\Models\Admin\Support\CaseColor;
use App\Models\Admin\Support\SupportCase;


class CaseType extends Model
{
    //use HasFactory;

    protected $table ='case_type';

    protected $fillable = [ 'name','user_id','color_id', 'description'];

    protected $with = ['color',];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function color()
    {
        return $this->hasOne(CaseColor::class, 'id' , 'color_id' )->select('id','name');
    }

    public function supportCase()
    {
        return $this->hasMany(SupportCase::class);
    }
}
