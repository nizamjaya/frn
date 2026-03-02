<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('weigh_ticket_id')->nullable()->constrained('weigh_tickets')->cascadeOnUpdate()->nullOnDelete();
            $table->decimal('quantity_weight', 15, 3);
            $table->decimal('unit_price', 18, 2);
            $table->decimal('amount', 18, 2);
            $table->timestamps();
            $table->index(['sale_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_items');
    }
};

