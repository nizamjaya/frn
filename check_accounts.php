<?php

use App\Models\ChartOfAccount;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$acc5101 = ChartOfAccount::where('code', '5-101')->first();
$acc4101 = ChartOfAccount::where('code', '4-101')->first();

echo "5-101 exists: " . ($acc5101 ? "Yes (ID: {$acc5101->id})" : "No") . "\n";
echo "4-101 exists: " . ($acc4101 ? "Yes (ID: {$acc4101->id})" : "No") . "\n";

if (!$acc5101) {
    echo "Creating 5-101...\n";
    ChartOfAccount::create([
        'code' => '5-101',
        'name' => 'Pembelian Barang',
        'type' => 'EXPENSE', // Or COST_OF_SALES? User said "Pembelian Barang". Usually Expense/COGS.
    ]);
}

if (!$acc4101) {
    echo "Creating 4-101...\n";
    ChartOfAccount::create([
        'code' => '4-101',
        'name' => 'Penjualan Besi Tua',
        'type' => 'REVENUE',
    ]);
}
