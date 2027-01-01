<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Temu bual koordinator LI dengan SV syarikat tentang seorang pelajar. */
class Interview extends Model
{
    public const MODES = [
        'online' => ['Dalam talian', 'bi-camera-video'],
        'phone' => ['Telefon', 'bi-telephone'],
        'onsite' => ['Lawatan ke syarikat', 'bi-building'],
    ];

    /** status => [label, warna badge] */
    public const STATUSES = [
        'proposed' => ['Menunggu jawapan SV', 'warning'],
        'confirmed' => ['Disahkan SV', 'success'],
        'reschedule' => ['SV minta masa lain', 'danger'],
        'done' => ['Selesai', 'primary'],
        'cancelled' => ['Dibatalkan', 'secondary'],
    ];

    /** Status yang masih menunggu sesi berlangsung */
    public const OPEN = ['proposed', 'confirmed', 'reschedule'];

    /** Penilaian 1-5. Tukar senarai di sini untuk mengubah borang. */
    public const RATINGS = [
        'attendance' => 'Kehadiran dan disiplin',
        'quality' => 'Kualiti kerja',
        'communication' => 'Komunikasi',
        'initiative' => 'Inisiatif dan kesediaan belajar',
        'teamwork' => 'Kerja berpasukan',
    ];

    /** Soalan temu bual. Tukar senarai di sini untuk mengubah borang. */
    public const QUESTIONS = [
        'tasks' => 'Apakah tugas utama pelajar, dan adakah ia selari dengan skop kerja asal?',
        'strengths' => 'Apakah kekuatan pelajar yang paling ketara?',
        'improve' => 'Apakah yang perlu diperbaiki oleh pelajar?',
        'issues' => 'Adakah terdapat isu yang perlu perhatian pihak universiti?',
        'future' => 'Adakah syarikat bersedia menerima pelajar LI lagi? Apakah cadangan tuan/puan?',
    ];

    protected $fillable = [
        'placement_id', 'company_supervisor_id', 'user_id', 'scheduled_at', 'mode', 'location', 'agenda',
        'status', 'sv_note', 'ratings', 'answers', 'summary', 'completed_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
        'ratings' => 'array',
        'answers' => 'array',
    ];

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(CompanySupervisor::class, 'company_supervisor_id')->withTrashed();
    }

    /** Kakitangan yang menemu bual */
    public function interviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->whereHas('placement', fn ($q) => $q->visibleTo($user));
    }

    public function isOpen(): bool
    {
        return in_array($this->status, self::OPEN, true);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0];
    }

    public function statusColor(): string
    {
        return self::STATUSES[$this->status][1];
    }

    public function modeLabel(): string
    {
        return self::MODES[$this->mode][0];
    }

    public function modeIcon(): string
    {
        return self::MODES[$this->mode][1];
    }

    /** cth. "Isnin, 11 Januari 2027, 10:00 AM" */
    public function whenLabel(): string
    {
        return $this->scheduled_at->locale('ms')->translatedFormat('l, j F Y').', '.$this->scheduled_at->format('g:i A');
    }

    public function averageRating(): ?float
    {
        $values = array_filter($this->ratings ?? []);

        return $values === [] ? null : round(array_sum($values) / count($values), 1);
    }
}
