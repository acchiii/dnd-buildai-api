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
        // Schema::create('notifications', function (Blueprint $table) {
        //     $table->id('notification_id');
        //     $table->foreignId('user_id')->constrained('users','user_id')->cascadeOnDelete();
        //     // $table->timestamps();
        // });
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notification_id');
            $table->foreignId('user_id')->nullable()->constrained('users','user_id')->cascadeOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects','project_id')->cascadeOnDelete();
            $table->string('notification_title');
            $table->text('notification_message');
            $table->string('notification_type');
            $table->boolean('is_read')->default(false);
            $table->datetime('date_created')->useCurrent();
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
