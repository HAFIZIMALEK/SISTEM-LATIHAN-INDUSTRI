<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Maklumat tambahan yang diperlukan oleh templat Practical Training Log Book. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->date('birth_date')->nullable();
            $table->string('birth_place', 120)->nullable();
        });

        Schema::table('placements', function (Blueprint $table) {
            $table->string('training_address', 500)->nullable(); // alamat pelajar semasa LI
            $table->text('logbook_remarks')->nullable();         // ulasan pejabat (Dean / Course Tutor)
        });
    }

    public function down(): void
    {
        Schema::table('students', fn (Blueprint $table) => $table->dropColumn(['birth_date', 'birth_place']));
        Schema::table('placements', fn (Blueprint $table) => $table->dropColumn(['training_address', 'logbook_remarks']));
    }
};
