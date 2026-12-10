<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeSkill extends Model
{
    protected $table = 'resume_skills';

    protected $fillable = ['resume_id', 'name', 'sort_order'];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}
