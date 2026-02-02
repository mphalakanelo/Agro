<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KYCDocuments extends Model
{
    //use HasFactory;
    protected $table = 'kyc_documents';

    protected $fillable = ['user_id','omang','passport','compliance','status'];

    /**
     * Get the user that owns the KycDocuments
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
