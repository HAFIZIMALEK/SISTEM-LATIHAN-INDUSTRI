<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu baris sahaja: letterhead, rujukan, penandatangan dan nota surat permohonan LI
        Schema::create('letter_settings', function (Blueprint $table) {
            $table->id();
            // Letterhead
            $table->string('institution_name')->nullable();
            $table->string('faculty_name')->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 60)->nullable();
            $table->string('fax', 60)->nullable();
            $table->string('website')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('banner_path')->nullable();   // imej letterhead penuh (menggantikan teks jika ada)
            // Kandungan surat
            $table->string('ref_prefix', 40)->nullable();
            $table->string('course_code', 40)->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_phone', 60)->nullable();
            $table->string('contact_email')->nullable();
            // Tandatangan & nota
            $table->string('signatory_name')->nullable();
            $table->string('signatory_title')->nullable();
            $table->string('signature_path')->nullable();
            $table->string('closing_note')->nullable();
            $table->string('tagline')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_settings');
    }
};
