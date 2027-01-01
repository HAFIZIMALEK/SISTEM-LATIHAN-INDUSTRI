<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Pindahkan gambar bukti logbook sedia ada dari disk awam ke disk peribadi (path dalam jadual kekal sama). */
return new class extends Migration
{
    public function up(): void
    {
        $this->move('public', 'local');
    }

    public function down(): void
    {
        $this->move('local', 'public');
    }

    private function move(string $from, string $to): void
    {
        DB::table('logbook_images')->pluck('image_path')->each(function (string $path) use ($from, $to) {
            if (! Storage::disk($from)->exists($path)) {
                return;
            }

            // Padam fail asal hanya selepas salinan berjaya
            if (Storage::disk($to)->put($path, Storage::disk($from)->get($path))) {
                Storage::disk($from)->delete($path);
            }
        });
    }
};
