<?php

namespace App\Models\Admin\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class CaseColor extends Model
{

    protected $table = 'case_color';

    protected $fillable = ['user_id','name','color_code'];

    /**
     * Get the user that owns the CaseColor
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
