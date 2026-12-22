<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('week_no');
            $table->date('week_start');
            $table->date('week_end');
            $table->text('activities');
            $table->text('learning_outcome')->nullable();
            $table->string('status', 20)->default('submitted'); // submitted|verified
            $table->text('comment')->nullable();                // komen penyelia/koordinator
            $table->timestamps();

            $table->unique(['placement_id', 'week_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logbooks');
    }
};
