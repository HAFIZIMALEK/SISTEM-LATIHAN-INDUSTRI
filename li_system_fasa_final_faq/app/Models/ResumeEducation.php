<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeEducation extends Model
{
    protected $table = 'resume_educations';

    protected $fillable = ['resume_id', 'institution', 'qualification', 'start_year', 'end_year', 'sort_order'];

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }
}
