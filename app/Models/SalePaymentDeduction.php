<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalePaymentDeduction extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_payment_id',
        'deduction_type',
        'amount',
        'chart_of_account_id',
        'notes',
    ];

    public function salePayment()
    {
        return $this->belongsTo(SalePayment::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
}
