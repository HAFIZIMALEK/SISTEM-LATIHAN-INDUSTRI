<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SV syarikat yang diberi akses portal oleh kakitangan (tiada akaun; masuk melalui pautan emel)
        Schema::create('company_supervisors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('email');
            $table->unsignedInteger('link_version')->default(1); // ditambah apabila akses dibatalkan
            $table->timestamp('expires_at')->nullable();         // null = akses dibatalkan
            $table->timestamp('last_access_at')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'email']);
        });

        // Pengesahan SV diasingkan daripada status/comment koordinator
        Schema::table('logbooks', function (Blueprint $table) {
            $table->text('sv_comment')->nullable();
            $table->string('sv_name', 120)->nullable();
            $table->timestamp('sv_verified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('logbooks', fn (Blueprint $table) => $table->dropColumn(['sv_comment', 'sv_name', 'sv_verified_at']));
        Schema::dropIfExists('company_supervisors');
    }
};
