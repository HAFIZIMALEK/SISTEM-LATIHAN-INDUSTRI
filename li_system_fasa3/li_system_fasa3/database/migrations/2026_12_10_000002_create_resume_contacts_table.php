<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CONTACT
        Schema::create('resume_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone', 20);
            $table->string('email');
            $table->string('address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resume_contacts');
    }
};
