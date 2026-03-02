<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weigh_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no')->unique();
            $table->dateTime('ticket_date');
            $table->string('vehicle_no')->nullable();
            $table->string('driver_name')->nullable();
            $table->decimal('gross_weight', 15, 3);
            $table->decimal('tare_weight', 15, 3)->default(0);
            $table->decimal('net_weight', 15, 3);
            $table->foreignId('material_id')->nullable()->constrained('materials')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->cascadeOnUpdate()->nullOnDelete();
            $table->string('direction');
            $table->decimal('weigh_fee', 18, 2)->default(0);
            $table->string('currency')->default('IDR');
            $table->string('status')->default('draft');
            $table->timestamps();
            $table->index(['ticket_date', 'direction', 'warehouse_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weigh_tickets');
    }
};

