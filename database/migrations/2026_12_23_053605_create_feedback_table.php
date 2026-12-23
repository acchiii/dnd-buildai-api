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
        Schema::create('feedback', function (Blueprint $table) {
            $table->id('feedback_id');
            $table->foreignId('inquiry_id')->nullable()->constrained('inquiries', 'inquiry_id')->cascadeOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects', 'project_id')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
            $table->foreignId('quotation_id')->nullable()->constrained('quotations', 'quotation_id')->cascadeOnDelete();
            $table->string('feedback_type'); //Type of feedback, such as inquiry review, clarification, or quotation revision  
            $table->text('feedback_message'); 
            $table->datetime('date_created')->useCurrent(); 
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
