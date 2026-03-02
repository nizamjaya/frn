<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_loans', function (Blueprint $table) {
            $table->foreignId('cash_account_id')->nullable()->after('status')->constrained('chart_of_accounts')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('loan_account_id')->nullable()->after('cash_account_id')->constrained('chart_of_accounts')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('interest_expense_account_id')->nullable()->after('loan_account_id')->constrained('chart_of_accounts')->cascadeOnUpdate()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bank_loans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cash_account_id');
            $table->dropConstrainedForeignId('loan_account_id');
            $table->dropConstrainedForeignId('interest_expense_account_id');
        });
    }
};

