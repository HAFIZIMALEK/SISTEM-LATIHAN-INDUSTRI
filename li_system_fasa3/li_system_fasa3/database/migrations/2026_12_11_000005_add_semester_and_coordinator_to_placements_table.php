<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nullable: permohonan lama (sebelum fasa ini) tiada semester/koordinator pilihan.
        Schema::table('placements', function (Blueprint $table) {
            $table->foreignId('semester_id')->nullable()->after('company_id')->constrained()->nullOnDelete();
            $table->foreignId('coordinator_id')->nullable()->after('semester_id')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('coordinator_id');
            $table->dropConstrainedForeignId('semester_id');
        });
    }
};
