<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankLoan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_no',
        'bank_name',
        'principal_amount',
        'disbursement_date',
        'status',
        'cash_account_id',
        'loan_account_id',
        'notes',
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'disbursement_date' => 'datetime',
    ];

    public function transactions()
    {
        return $this->hasMany(BankLoanTransaction::class);
    }

    public function cashAccount()
    {
        return $this->belongsTo(\App\Models\ChartOfAccount::class, 'cash_account_id');
    }

    public function loanAccount()
    {
        return $this->belongsTo(\App\Models\ChartOfAccount::class, 'loan_account_id');
    }
}
