<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_date',
        'category',
        'source_type',
        'source_id',
        'account_id',
        'cash_account_id',
        'amount',
        'currency',
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function account()
    {
        return $this->belongsTo(\App\Models\ChartOfAccount::class, 'account_id');
    }

    public function cashAccount()
    {
        return $this->belongsTo(\App\Models\ChartOfAccount::class, 'cash_account_id');
    }
}

