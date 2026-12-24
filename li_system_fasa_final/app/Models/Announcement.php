<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Pengumuman kakitangan untuk mempromosi syarikat yang membuka kekosongan LI. */
class Announcement extends Model
{
    protected $fillable = ['user_id', 'company_id', 'title', 'body', 'slots', 'closing_date', 'is_pinned'];

    protected $casts = ['closing_date' => 'date', 'is_pinned' => 'boolean'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /** Belum tamat tempoh (tiada tarikh tutup, atau tarikh tutup belum lepas) */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('closing_date')->orWhereDate('closing_date', '>=', today()));
    }

    public function isClosed(): bool
    {
        return $this->closing_date !== null && $this->closing_date->lt(today());
    }
}
