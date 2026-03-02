<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_credits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('credit_date');
            $table->string('type');
            $table->decimal('amount', 18, 2);
            $table->boolean('is_applied')->default(false);
            $table->string('notes')->nullable();
            $table->timestamps();
            $table->index(['customer_id', 'credit_date', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_credits');
    }
};

