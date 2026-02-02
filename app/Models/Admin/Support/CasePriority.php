<?php

namespace App\Models\Admin\Support;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Admin\Support\CaseColor;
use App\Models\Admin\Support\SupportCase;
use App\Models\User;


class CasePriority extends Model
{
    //use HasFactory;
    protected $table = 'case_priority';

    protected $fillable = ['id','user_id','name','color_id',];

    protected $with = ['caseColor', 'user'];


    /**
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function caseColor()
    {
        return $this->hasOne(CaseColor::class, 'id','color_id');
    }

    public function supportCase()
    {
        return $this->hasMany(SupportCase::class);
    }

}
