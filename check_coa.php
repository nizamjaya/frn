<?php
$accounts = \App\Models\ChartOfAccount::all();
foreach($accounts as $acc) {
    echo $acc->code . " - " . $acc->name . " (" . $acc->type . ")\n";
}
