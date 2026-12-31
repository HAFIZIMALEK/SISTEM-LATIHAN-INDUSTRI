<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    protected $fillable = [
        'user_id', 'student_no', 'ic_no', 'programme', 'programme_id',
        'semester', 'cgpa', 'phone', 'address',
        'birth_date', 'birth_place',
    ];

    protected $casts = ['birth_date' => 'date'];

    /** Tarikh lahir yang disimpan, atau diambil daripada 6 digit pertama No. KP (YYMMDD) */
    public function birthDate(): ?\Illuminate\Support\Carbon
    {
        if ($this->birth_date) {
            return $this->birth_date;
        }

        if (! preg_match('/^(\d{2})(\d{2})(\d{2})/', (string) $this->ic_no, $m) || ! checkdate((int) $m[2], (int) $m[3], 2000 + (int) $m[1])) {
            return null;
        }

        $date = \Illuminate\Support\Carbon::create(2000 + (int) $m[1], (int) $m[2], (int) $m[3]);

        return $date->isFuture() ? $date->subYears(100) : $date;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programmeRecord(): BelongsTo
    {
        return $this->belongsTo(Programme::class, 'programme_id');
    }

    /** Pelajar yang boleh dilihat oleh pengguna: admin semua, koordinator ikut program diselia */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isCoordinator()) {
            return $query->whereIn('programme_id', $user->programmes()->pluck('programmes.id'));
        }

        return $query->whereRaw('1 = 0');
    }

    public function isCoordinatedBy(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isCoordinator()
            && $this->programme_id !== null
            && $user->programmes()->where('programmes.id', $this->programme_id)->exists();
    }

    public function resumeProgress(): array
    {
        return \App\Support\ResumeProgress::for($this->resume);
    }

    public function hasCompleteResume(): bool
    {
        return $this->resumeProgress()['complete'];
    }

    /** Koordinator bertugas: daripada penempatan yang diluluskan, atau permohonan aktif terkini */
    public function currentCoordinator(): ?User
    {
        $placements = $this->placements->sortByDesc('id');

        return ($placements->firstWhere('status', 'approved') ?? $placements->firstWhere('status', 'pending'))?->coordinator;
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function resume(): HasOne
    {
        return $this->hasOne(Resume::class);
    }
}
