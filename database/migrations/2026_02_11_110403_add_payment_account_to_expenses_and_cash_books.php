<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->foreignId('payment_account_id')->nullable()->after('account_id')->constrained('chart_of_accounts')->cascadeOnUpdate()->nullOnDelete();
        });

        Schema::table('cash_books', function (Blueprint $table) {
            $table->foreignId('cash_account_id')->nullable()->after('account_id')->constrained('chart_of_accounts')->cascadeOnUpdate()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_account_id');
        });

        Schema::table('cash_books', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cash_account_id');
        });
    }
};
