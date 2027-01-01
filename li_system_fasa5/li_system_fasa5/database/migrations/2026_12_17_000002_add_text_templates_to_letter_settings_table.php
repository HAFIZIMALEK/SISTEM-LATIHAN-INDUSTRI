<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ayat surat yang boleh diubah admin & koordinator (null = guna ayat lalai dalam LetterSetting::TEXT_DEFAULTS)
        Schema::table('letter_settings', function (Blueprint $table) {
            $table->text('subject_line')->nullable();
            $table->text('opening_line')->nullable();
            $table->text('body_paragraphs')->nullable();
            $table->text('closing_line')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('letter_settings', fn (Blueprint $table) => $table->dropColumn(['subject_line', 'opening_line', 'body_paragraphs', 'closing_line']));
    }
};
