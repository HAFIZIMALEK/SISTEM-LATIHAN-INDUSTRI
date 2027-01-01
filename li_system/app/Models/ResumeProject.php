<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeProject extends Model
{
    protected $table = 'resume_projects';

    protected $fillable = ['resume_id', 'title', 'year', 'description', 'sort_order'];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}
