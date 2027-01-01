<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeExperience extends Model
{
    protected $table = 'resume_experiences';

    protected $fillable = ['resume_id', 'position', 'company', 'start_year', 'end_year', 'description', 'sort_order'];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}
