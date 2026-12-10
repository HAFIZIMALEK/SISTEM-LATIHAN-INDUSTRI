<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeContact extends Model
{
    protected $table = 'resume_contacts';

    protected $fillable = ['resume_id', 'phone', 'email', 'address'];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}
