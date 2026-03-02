<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_credit_id',
        'sale_id',
        'amount_applied',
        'applied_at',
    ];

    protected $casts = [
        'amount_applied' => 'decimal:2',
        'applied_at' => 'datetime',
    ];

    public function credit()
    {
        return $this->belongsTo(\App\Models\CustomerCredit::class, 'customer_credit_id');
    }

    public function sale()
    {
        return $this->belongsTo(\App\Models\Sale::class, 'sale_id');
    }
}

