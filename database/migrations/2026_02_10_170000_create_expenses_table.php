<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->dateTime('expense_date');
            $table->foreignId('account_id')->nullable()->constrained('chart_of_accounts')->cascadeOnUpdate()->nullOnDelete();
            $table->decimal('amount', 18, 2);
            $table->string('currency')->default('IDR');
            $table->string('notes')->nullable();
            $table->timestamps();
            $table->index(['expense_date', 'account_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
