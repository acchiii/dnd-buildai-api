<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('progress_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->foreignId('project_id')->constrained('projects','project_id')->cascadeOnDelete();
            $table->text('progress_notes');
            $table->integer('percent_complete');
            $table->string('photo_path');
            $table->datetime('date_logged')->useCurrent();
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress_logs');
    }
};
