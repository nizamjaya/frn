<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'sale_date',
        'customer_id',
        'warehouse_id',
        'user_id',
        'total_weight',
        'total_amount',
        'currency',
        'status',
        'notes',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'total_weight' => 'decimal:3',
        'total_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }


    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Warehouse::class);
    }

    public function items()
    {
        return $this->hasMany(\App\Models\SaleItem::class);
    }

    public function payments()
    {
        return $this->hasMany(\App\Models\SalePayment::class);
    }
}
