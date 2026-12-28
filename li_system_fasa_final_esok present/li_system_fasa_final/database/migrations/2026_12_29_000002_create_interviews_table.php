<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Temu bual koordinator dengan SV syarikat tentang seorang pelajar
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_supervisor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // kakitangan yang menemu bual
            $table->dateTime('scheduled_at');               // masa Malaysia, seperti yang ditaip
            $table->string('mode', 20);                     // online|phone|onsite
            $table->string('location', 500);                // pautan / no. telefon / alamat
            $table->text('agenda')->nullable();
            $table->string('status', 20)->default('proposed'); // proposed|confirmed|reschedule|done|cancelled
            $table->text('sv_note')->nullable();            // jawapan SV jika minta masa lain
            $table->json('ratings')->nullable();
            $table->json('answers')->nullable();
            $table->text('summary')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
