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
        Schema::create('quotations', function (Blueprint $table) {
            $table->id('quotation_id');
            $table->foreignId('project_id')->constrained('projects', 'project_id')->cascadeOnDelete();
            $table->string('quotation_number')->unique();
            $table->foreignId('estimate_id')->constrained('estimates', 'estimate_id')->cascadeOnDelete();
            $table->decimal('labor_cost');
            $table->decimal('material_cost'); //Estimated material cost carried over from the estimate
            $table->decimal('other_charges');
            $table->decimal('total_amount');
            $table->enum('status', [
                'Pending', 'Accepted', 'Revised'
            ]);
            $table->date('date_issued')->useCurrent();
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
