<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('price_type');
            $table->decimal('price', 18, 2);
            $table->string('currency')->default('IDR');
            $table->date('effective_date');
            $table->timestamps();
            $table->unique(['material_id', 'price_type', 'effective_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_lists');
    }
};

