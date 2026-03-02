<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_loan_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_loan_id')->constrained('bank_loans')->cascadeOnUpdate()->cascadeOnDelete();
            $table->date('transaction_date');
            $table->string('type');
            $table->decimal('amount', 18, 2);
            $table->string('notes')->nullable();
            $table->timestamps();
            $table->index(['bank_loan_id', 'transaction_date', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_loan_transactions');
    }
};

