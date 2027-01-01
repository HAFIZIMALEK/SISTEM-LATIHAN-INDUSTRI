<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Log emel yang dihantar terus kepada PIC syarikat. */
class CompanyMessage extends Model
{
    protected $fillable = ['company_id', 'user_id', 'to_email', 'subject', 'body', 'attached_resume'];

    protected $casts = ['attached_resume' => 'boolean'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
