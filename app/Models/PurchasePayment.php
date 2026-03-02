<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchasePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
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

    public function purchase()
    {
        return $this->belongsTo(\App\Models\Purchase::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}

