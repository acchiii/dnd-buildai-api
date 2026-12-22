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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id('contract_id');
            $table->foreignId('quotation_id')->constrained('quotations', 'quotation_id')->cascadeOnDelete();
            $table->string('contract_terms');
            $table->enum('contract_status', [
                'Draft', 'Active', 'Completed'
                ]);
            $table->date('date_signed');

            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
