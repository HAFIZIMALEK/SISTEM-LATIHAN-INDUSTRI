<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kandungan fail disulitkan (Crypt) dan disimpan pada disk persendirian; jadual ini hanya metadata.
        Schema::create('resume_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('issuer', 150)->nullable();
            $table->unsignedSmallInteger('issued_year')->nullable();
            $table->string('path');               // cth: certificates/<uuid>.enc
            $table->string('original_name');
            $table->string('mime', 100);
            $table->unsignedInteger('size');      // saiz asal (bait)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resume_certificates');
    }
};
