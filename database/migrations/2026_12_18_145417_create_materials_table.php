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
        Schema::create('materials', function (Blueprint $table) {
            $table->id('material_id');
            $table->unsignedBigInteger('supplier_id');
            $table->string('material_name');
            $table->string('category');
            $table->text('description');
            $table->string('specification');
            $table->string('unit');
            $table->decimal('unit_price', 10, 2);
            $table->enum('availability', [
                'Available', 'Limited', 'Unavailable'
            ]);
            $table->dateTime('date_updated')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
