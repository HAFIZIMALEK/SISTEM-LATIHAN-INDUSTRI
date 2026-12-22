<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            $table->string('verify_token', 40)->nullable()->unique()->after('status'); // untuk QR pada surat
        });

        // Isi token bagi permohonan sedia ada
        DB::table('placements')->whereNull('verify_token')->pluck('id')->each(
            fn ($id) => DB::table('placements')->where('id', $id)->update(['verify_token' => Str::random(32)])
        );
    }

    public function down(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            $table->dropUnique(['verify_token']);
            $table->dropColumn('verify_token');
        });
    }
};
