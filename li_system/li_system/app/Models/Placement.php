<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Placement extends Model
{
    protected $fillable = [
        'student_id', 'company_id', 'department', 'job_title', 'job_scope',
        'supervisor_name', 'supervisor_email', 'supervisor_phone',
        'start_date', 'end_date', 'allowance', 'status', 'remarks',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'allowance' => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function logbooks(): HasMany
    {
        return $this->hasMany(Logbook::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'success',
            'rejected' => 'danger',
            default => 'warning',
        };
    }

    /** Bilangan minggu LI (dikira dari tarikh mula & tamat) */
    public function getTotalWeeksAttribute(): int
    {
        return (int) ceil(($this->start_date->diffInDays($this->end_date) + 1) / 7);
    }
}
