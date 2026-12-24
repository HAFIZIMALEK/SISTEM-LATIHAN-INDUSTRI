<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/** Gambar bukti logbook. Disimpan pada disk peribadi; dilihat hanya melalui route 'logbooks.image'. */
class LogbookImage extends Model
{
    public const DISK = 'local';

    protected static function booted(): void
    {
        static::deleting(function (LogbookImage $image) {
            Storage::disk(self::DISK)->delete($image->image_path);
        });
    }

    protected $fillable = [
        'logbook_id',
        'image_path',
    ];

    public function logbook(): BelongsTo
    {
        return $this->belongsTo(Logbook::class);
    }
}
