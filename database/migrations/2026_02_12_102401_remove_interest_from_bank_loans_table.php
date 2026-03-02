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
        Schema::table('bank_loans', function (Blueprint $table) {
            $table->dropColumn('interest_rate');
            if (Schema::hasColumn('bank_loans', 'interest_expense_account_id')) {
                $table->dropForeign(['interest_expense_account_id']);
                $table->dropColumn('interest_expense_account_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_loans', function (Blueprint $table) {
            $table->decimal('interest_rate', 8, 4)->default(0);
            $table->foreignId('interest_expense_account_id')->nullable()->constrained('chart_of_accounts')->nullOnDelete();
        });
    }
};
