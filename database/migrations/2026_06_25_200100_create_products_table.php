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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->enum('unit_of_measure', ['Unidad', 'Display', 'Caja']);
            $table->text('observations');
            $table->foreignId('brand_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('inventory_quantity');
            $table->timestamps();

            $table->index(['brand_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
