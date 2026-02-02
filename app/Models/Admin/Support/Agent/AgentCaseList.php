<?php

namespace App\Models\Admin\Support\Agent;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Support\CaseStatus;
use App\Models\Admin\Support\CaseType;
use App\Models\Admin\Support\CasePriority;
use App\Models\Admin\Support\SupportCase;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;


class AgentCaseList extends Model
{
   // use HasFactory;

   protected $table ='agent_case';
   protected $fillable = [ 'id','agent_id','case_id'];

   /**
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */

    public function cases(): BelongsTo
    {
        return $this->belongsTo(SupportCase::class, 'case_id');
    }
}
