<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

use App\Models\BankLoan;
use App\Models\BankLoanTransaction;
use App\Models\CashBook;
use App\Models\JournalEntry;
use Carbon\Carbon;

echo "Fixing Bank Loan Times...\n";

// Fix Bank Loans
$loans = BankLoan::all();
foreach ($loans as $loan) {
    $date = Carbon::parse($loan->disbursement_date);
    if ($date->format('H:i:s') === '00:00:00' && $loan->created_at) {
        // Use created_at time
        $time = Carbon::parse($loan->created_at);
        $date->setTime($time->hour, $time->minute, $time->second);
        
        $loan->disbursement_date = $date;
        $loan->save();
        echo "Updated Loan {$loan->loan_no} date to {$date}\n";
    }
}

// Fix Transactions
$txs = BankLoanTransaction::all();
foreach ($txs as $tx) {
    $date = Carbon::parse($tx->transaction_date);
    if ($date->format('H:i:s') === '00:00:00' && $tx->created_at) {
        $time = Carbon::parse($tx->created_at);
        $date->setTime($time->hour, $time->minute, $time->second);
        
        $tx->transaction_date = $date;
        $tx->save();
        echo "Updated Tx ID {$tx->id} date to {$date}\n";
        
        // Update related CashBook
        $cb = CashBook::where('source_type', 'bank_loan_tx')->where('source_id', $tx->id)->first();
        if ($cb) {
            $cbDate = Carbon::parse($cb->transaction_date);
            // Only update if currently 00:00:00
            if ($cbDate->format('H:i:s') === '00:00:00') {
                 $cb->transaction_date = $date;
                 $cb->save();
                 echo "  Updated CashBook ID {$cb->id}\n";
            }
        }
        
        // Update related JournalEntry
        $je = JournalEntry::where('source_type', 'bank_loan_tx')->where('source_id', $tx->id)->first();
        if ($je) {
            $jeDate = Carbon::parse($je->entry_date);
            if ($jeDate->format('H:i:s') === '00:00:00') {
                 $je->entry_date = $date;
                 $je->save();
                 echo "  Updated JournalEntry ID {$je->id}\n";
            }
        }
    }
}

echo "Done.\n";
