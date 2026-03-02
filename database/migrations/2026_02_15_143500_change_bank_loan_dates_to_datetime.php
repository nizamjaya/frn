<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah bank_loans.disbursement_date ke DATETIME
        DB::statement('ALTER TABLE bank_loans MODIFY COLUMN disbursement_date DATETIME');
        
        // Ubah bank_loan_transactions.transaction_date ke DATETIME
        DB::statement('ALTER TABLE bank_loan_transactions MODIFY COLUMN transaction_date DATETIME');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE bank_loans MODIFY COLUMN disbursement_date DATE');
        DB::statement('ALTER TABLE bank_loan_transactions MODIFY COLUMN transaction_date DATE');
    }
};
