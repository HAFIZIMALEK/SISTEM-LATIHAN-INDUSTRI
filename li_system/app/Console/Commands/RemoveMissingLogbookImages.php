<?php

namespace App\Console\Commands;

use App\Models\LogbookImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/** Buang rekod gambar bukti yang failnya sudah tiada, supaya pelajar boleh muat naik semula. */
class RemoveMissingLogbookImages extends Command
{
    protected $signature = 'logbook:buang-gambar-hilang';

    protected $description = 'Buang rekod gambar logbook yang failnya tiada';

    public function handle(): int
    {
        // Fail di lokasi lama (public) dikira masih ada, jadi tidak dibuang
        $missing = LogbookImage::with('logbook.placement.student.user')->get()->reject(
            fn (LogbookImage $i) => Storage::disk(LogbookImage::DISK)->exists($i->image_path)
                || Storage::disk('public')->exists($i->image_path)
        );

        if ($missing->isEmpty()) {
            $this->info('Tiada gambar yang hilang.');

            return self::SUCCESS;
        }

        $this->table(['ID', 'Pelajar', 'Minggu'], $missing->map(fn (LogbookImage $i) => [
            $i->id, $i->logbook->placement->student->user->name, $i->logbook->week_no,
        ]));

        if (! $this->confirm('Buang '.$missing->count().' rekod gambar ini? Tindakan ini tidak boleh dibatalkan.')) {
            $this->line('Dibatalkan. Tiada apa-apa dibuang.');

            return self::SUCCESS;
        }

        $missing->each->delete();
        $this->info($missing->count().' rekod gambar dibuang.');

        return self::SUCCESS;
    }
}
