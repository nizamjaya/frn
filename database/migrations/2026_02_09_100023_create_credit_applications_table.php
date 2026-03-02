<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_credit_id')->constrained('customer_credits')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnUpdate()->restrictOnDelete();
            $table->decimal('amount_applied', 18, 2);
            $table->dateTime('applied_at');
            $table->timestamps();
            $table->index(['customer_credit_id', 'sale_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_applications');
    }
};

