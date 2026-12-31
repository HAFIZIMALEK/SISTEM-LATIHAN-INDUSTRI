<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Placement extends Model
{
    protected $fillable = [
        'student_id', 'company_id', 'semester_id', 'coordinator_id', 'department', 'job_title', 'job_scope',
        'supervisor_name', 'supervisor_email', 'supervisor_phone',
        'start_date', 'end_date', 'allowance', 'status', 'remarks', 'verify_token', 'letter_downloaded_at', 'emailed_at',
        'training_address', 'logbook_remarks',
    ];

    protected static function booted(): void
    {
        // Token unik untuk kod QR pengesahan pada surat
        static::creating(function (Placement $p) {
            $p->verify_token ??= \Illuminate\Support\Str::random(32);
        });

        // Padam logbook melalui model supaya fail gambar bukti turut dibuang
        static::deleting(fn (Placement $p) => $p->logbooks()->get()->each->delete());
    }

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'letter_downloaded_at' => 'datetime',
        'emailed_at' => 'datetime',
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

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coordinator_id');
    }

    /**
     * Permohonan yang boleh dilihat: admin semua; koordinator = yang memilihnya, atau permohonan lama
     * tanpa koordinator bagi program yang diselia; pelajar = miliknya sendiri.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isCoordinator()) {
            $programmeIds = $user->programmes()->pluck('programmes.id');

            return $query->where(fn ($w) => $w->where('coordinator_id', $user->id)
                ->orWhere(fn ($x) => $x->whereNull('coordinator_id')
                    ->whereHas('student', fn ($s) => $s->whereIn('programme_id', $programmeIds))));
        }

        return $query->where('student_id', $user->student?->id ?? 0);
    }

    public function isCoordinatedBy(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isCoordinator()) {
            return false;
        }

        return $this->coordinator_id !== null
            ? $this->coordinator_id === $user->id
            : $this->student->isCoordinatedBy($user);
    }

    /** Diluluskan dan belum lama tamat: penempatan yang SV boleh lihat dalam portal */
    public function scopeSupervisable(Builder $query): Builder
    {
        return $query->where('status', 'approved')
            ->whereDate('end_date', '>=', today()->subDays(CompanySupervisor::GRACE_DAYS));
    }

    public function isSupervisable(): bool
    {
        return $this->status === 'approved' && $this->end_date->gte(today()->subDays(CompanySupervisor::GRACE_DAYS));
    }

    /** Tapis mengikut sama ada syarikat mempunyai sekurang-kurangnya seorang SV aktif */
    public function scopeHasActiveSupervisor(Builder $query, bool $has = true): Builder
    {
        $active = fn ($q) => $q->where('expires_at', '>', now());

        return $has
            ? $query->whereHas('company.supervisors', $active)
            : $query->whereDoesntHave('company.supervisors', $active);
    }

    public function companyHasActiveSupervisor(): bool
    {
        return $this->company->supervisors->contains(fn ($s) => $s->isActive());
    }

    /** Rekod akses bagi SV yang dinamakan pelajar; null jika belum diberi akses */
    public function namedSupervisor(): ?CompanySupervisor
    {
        $email = mb_strtolower(trim((string) $this->supervisor_email));

        return $this->company->supervisors->first(fn ($s) => mb_strtolower($s->email) === $email);
    }

    public function otherActiveSupervisors(): \Illuminate\Support\Collection
    {
        $named = $this->namedSupervisor();

        return $this->company->supervisors->filter(fn ($s) => $s->isActive() && $s->id !== $named?->id)->values();
    }

    /** Temu bual koordinator dengan SV tentang penempatan ini */
    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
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
