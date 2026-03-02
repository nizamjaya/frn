<?php
use App\Models\CashBook;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$updatedIncome = CashBook::where('category', 'income')->update(['category' => 'cash_in']);
$updatedExpense = CashBook::where('category', 'expense')->update(['category' => 'cash_out']);

echo "Updated $updatedIncome income records to cash_in.\n";
echo "Updated $updatedExpense expense records to cash_out.\n";
