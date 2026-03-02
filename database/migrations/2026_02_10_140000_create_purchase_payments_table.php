<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->cascadeOnUpdate()->cascadeOnDelete();
            $table->dateTime('payment_date');
            $table->string('method'); // MANUAL_FULL | MANUAL_PARTIAL | DP_OFFSET
            $table->decimal('amount', 18, 2);
            $table->string('notes')->nullable();
            $table->timestamps();
            $table->index(['purchase_id','payment_date','method']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_payments');
    }
};

