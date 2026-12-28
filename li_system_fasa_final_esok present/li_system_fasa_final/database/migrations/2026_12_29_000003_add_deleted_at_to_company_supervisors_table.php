<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SV yang pernah ditemu bual disembunyikan sahaja supaya rekod temu bual kekal
        Schema::table('company_supervisors', fn (Blueprint $table) => $table->softDeletes());
    }

    public function down(): void
    {
        Schema::table('company_supervisors', fn (Blueprint $table) => $table->dropSoftDeletes());
    }
};
