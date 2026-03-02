<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$accounts = \App\Models\ChartOfAccount::all();
foreach($accounts as $acc) {
    echo $acc->code . " | " . $acc->name . " | " . $acc->type . "\n";
}
