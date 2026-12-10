<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('programme_id')->nullable()->after('ic_no')->constrained()->nullOnDelete();
        });

        // Pindahkan teks program sedia ada (cth "CS110 - Diploma in ...") kepada jadual programmes.
        // Lajur students.programme dikekalkan (tidak dipadam) untuk keserasian paparan lama.
        $texts = DB::table('students')->whereNull('programme_id')->distinct()->pluck('programme');

        foreach ($texts as $text) {
            if (preg_match('/^\s*([A-Za-z0-9]+)\s*-\s*(.+)$/', $text, $m)) {
                $code = strtoupper($m[1]);
                $name = trim($m[2]);
            } else {
                $code = strtoupper(Str::limit(Str::slug($text, ''), 20, ''));
                $name = trim($text);
            }

            $id = DB::table('programmes')->where('code', $code)->value('id')
                ?? DB::table('programmes')->insertGetId([
                    'code' => $code, 'name' => $name, 'created_at' => now(), 'updated_at' => now(),
                ]);

            DB::table('students')->where('programme', $text)->update(['programme_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropConstrainedForeignId('programme_id');
        });
    }
};
