<?php

namespace App\Models\Admin\Support;

#use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Admin\Support\CaseType;
use App\Models\Admin\Support\CaseStatus;
use App\Models\Admin\Support\CaseMessage;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupportCase extends Model
{
    #use HasFactory;

    protected $table ='support_cases';

    protected $fillable = ['name','assigned_by','user_id', 'agent_id', 'case_type_id', 'case_priority_id', 'case_status_id' ,'subject'];

    /**
     * Get the agent associated with the SupportCase
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    /**
     * Get the user associated with the SupportCase
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    /**
     * Get the caseType associated with the SupportCase
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function caseType(){
        return $this->hasOne(CaseType::class, 'id', 'case_type_id')->select('id','name');
    }

    /**
     * Get the caseStatus associated with the SupportCase
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function caseStatus() : HasOne {
        return $this->hasOne(CaseStatus::class, 'id', 'case_status_id')->select('id','name');
    }

     /**
     * Get the casePriority associated with the SupportCase
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function casePriority(): HasOne {
        return $this->hasOne(CasePriority::class, 'id', 'case_priority_id')->select('id','name');
    }


      /**
     * Get all of the messages for the SupportCase
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function caseMessage() : HasMany {
        return $this->hasMany(CaseMessage::class,'support_case_id','id');
    }


}

