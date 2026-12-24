<?php

namespace App\Models;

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
    ];

    protected $casts = [
        'week_start' => 'date',
        'week_end' => 'date',
    ];

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    // A logbook entry can contain multiple evidence images
    public function images(): HasMany
    {
        return $this->hasMany(LogbookImage::class);
    }
}
