<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeReference extends Model
{
    protected $table = 'resume_references';

    protected $fillable = ['resume_id', 'name', 'position', 'company', 'phone', 'email', 'sort_order'];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}
