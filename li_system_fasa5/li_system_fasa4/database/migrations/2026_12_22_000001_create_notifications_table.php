<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Notifikasi pelajar (loceng di dashboard)
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // Kali terakhir pengguna membuka halaman Pengumuman (untuk bilangan pengumuman baharu)
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('announcements_seen_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('announcements_seen_at'));
        Schema::dropIfExists('notifications');
    }
};
