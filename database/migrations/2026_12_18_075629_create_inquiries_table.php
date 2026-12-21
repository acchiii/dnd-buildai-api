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
        Schema::create('inquiries', function (Blueprint $table) {

            $table->id('inquiry_id');
            $table->foreignId('user_id')->constrained('users','user_id')->cascadeOnDelete();
            $table->string('project_type', 100);
            $table->text('description');
            $table->string('preferred_location', 150);
             $table->string('room_photo_path', 255)->nullable();

            $table->enum('status', [
                'Pending',
                'Approved',
                'Declined'
            ])->default('Pending');

            $table->decimal('room_height', 5, 2)->nullable();
            $table->decimal('room_width', 5, 2)->nullable();

            $table->dateTime('date_submitted')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
