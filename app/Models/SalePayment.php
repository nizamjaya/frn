<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'user_id',
        'payment_date',
        'method',
        'amount',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function sale()
    {
        return $this->belongsTo(\App\Models\Sale::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function deductions()
    {
        return $this->hasMany(SalePaymentDeduction::class);
    }
}
