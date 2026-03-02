<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankLoanTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_loan_id',
        'transaction_date',
        'type',
        'amount',
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function loan()
    {
        return $this->belongsTo(BankLoan::class, 'bank_loan_id');
    }
}

