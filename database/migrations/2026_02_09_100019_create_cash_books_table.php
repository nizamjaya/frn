<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_books', function (Blueprint $table) {
            $table->id();
            $table->dateTime('transaction_date');
            $table->string('category');
            $table->string('source_type')->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->foreignId('account_id')->nullable()->constrained('chart_of_accounts')->cascadeOnUpdate()->nullOnDelete();
            $table->decimal('amount', 18, 2);
            $table->string('currency')->default('IDR');
            $table->string('notes')->nullable();
            $table->timestamps();
            $table->index(['transaction_date', 'category', 'source_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_books');
    }
};

