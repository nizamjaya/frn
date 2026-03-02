<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerCredit extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'account_id',
        'credit_date',
        'type',
        'amount',
        'is_applied',
        'notes',
    ];

    protected $casts = [
        'credit_date' => 'date',
        'amount' => 'decimal:2',
        'is_applied' => 'boolean',
    ];

    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class);
    }

    public function applications()
    {
        return $this->hasMany(\App\Models\CreditApplication::class);
    }
}

