<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Borang utama: Borang Permohonan Penempatan Latihan Industri
        Schema::create('placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->restrictOnDelete();
            $table->string('department', 120)->nullable();
            $table->string('job_title', 120);
            $table->text('job_scope');
            $table->string('supervisor_name', 120);
            $table->string('supervisor_email');
            $table->string('supervisor_phone', 20);
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('allowance', 8, 2)->nullable();
            $table->string('status', 20)->default('pending'); // pending|approved|rejected
            $table->text('remarks')->nullable();               // catatan koordinator
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('placements');
    }
};
