<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$loans = App\Models\BankLoan::all();
foreach ($loans as $l) {
    echo "Loan No: " . $l->loan_no . "\n";
    echo "Disbursement Date: " . $l->disbursement_date . "\n";
    echo "Created At: " . $l->created_at . "\n";
    echo "--------------------------\n";
}

$txs = App\Models\BankLoanTransaction::all();
foreach ($txs as $t) {
    echo "Tx ID: " . $t->id . "\n";
    echo "Tx Date: " . $t->transaction_date . "\n";
    echo "Created At: " . $t->created_at . "\n";
    echo "--------------------------\n";
}
