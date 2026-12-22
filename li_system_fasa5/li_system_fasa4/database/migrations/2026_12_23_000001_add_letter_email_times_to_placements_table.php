<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            $table->timestamp('letter_downloaded_at')->nullable(); // pelajar muat turun surat LI
            $table->timestamp('emailed_at')->nullable();           // pelajar emel surat kepada syarikat
        });
    }

    public function down(): void
    {
        Schema::table('placements', fn (Blueprint $table) => $table->dropColumn(['letter_downloaded_at', 'emailed_at']));
    }
};
