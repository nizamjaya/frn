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
        Schema::create('sale_payment_deductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_payment_id')->constrained('sale_payments')->cascadeOnDelete();
            $table->string('deduction_type'); // Biaya Bongkar, Bon Sopir, Lain-lain
            $table->decimal('amount', 15, 2);
            $table->foreignId('chart_of_account_id')->constrained('chart_of_accounts')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_payment_deductions');
    }
};
