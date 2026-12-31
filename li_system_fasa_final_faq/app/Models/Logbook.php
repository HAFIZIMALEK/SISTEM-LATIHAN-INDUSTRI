<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Logbook extends Model
{
    /** Bilangan logbook pada setiap muka surat senarai */
    public const PER_PAGE = 15;

    protected static function booted(): void
    {
        // Cascade pangkalan data tidak mencetuskan event model, jadi padam gambar satu demi satu
        static::deleting(fn (Logbook $logbook) => $logbook->images()->get()->each->delete());
    }

    protected $fillable = [
        'placement_id', 'week_no', 'week_start', 'week_end',
        'activities', 'learning_outcome', 'status', 'comment',
        'sv_comment', 'sv_name', 'sv_verified_at',
    ];

    protected $casts = [
        'week_start' => 'date',
        'week_end' => 'date',
        'sv_verified_at' => 'datetime',
    ];

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    /**
     * Giliran koordinator: SV sudah mengesahkan, atau syarikat tiada SV aktif (supaya pelajar tidak tersekat).
     * Mesti selari dengan svCleared().
     */
    public function scopeReadyForCoordinator(Builder $query): Builder
    {
        return $query->where('status', 'submitted')
            ->where(fn ($w) => $w->whereNotNull('sv_verified_at')
                ->orWhereHas('placement', fn ($p) => $p->hasActiveSupervisor(false)));
    }

    /** Dihantar pelajar tetapi masih menunggu SV mengesahkan */
    public function scopeWaitingForSupervisor(Builder $query): Builder
    {
        return $query->where('status', 'submitted')->whereNull('sv_verified_at')
            ->whereHas('placement', fn ($p) => $p->hasActiveSupervisor());
    }

    /** Langkah SV selesai atau tidak berkenaan */
    public function svCleared(): bool
    {
        return $this->sv_verified_at !== null || ! $this->placement->companyHasActiveSupervisor();
    }

    /** Tarikh pengesahan SV dalam waktu Malaysia */
    public function svVerifiedDate(): ?string
    {
        return $this->sv_verified_at?->timezone('Asia/Kuala_Lumpur')->format('d/m/Y');
    }

    // A logbook entry can contain multiple evidence images
    public function images(): HasMany
    {
        return $this->hasMany(LogbookImage::class);
    }
}
