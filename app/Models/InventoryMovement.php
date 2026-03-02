<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'movement_date',
        'warehouse_id',
        'material_id',
        'quantity',
        'unit_cost',
        'amount',
        'movement_type',
        'reference_type',
        'reference_id',
        'user_id',
    ];

    protected $casts = [
        'movement_date' => 'datetime',
        'quantity' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Warehouse::class);
    }

    public function material()
    {
        return $this->belongsTo(\App\Models\Material::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function reference()
    {
        return $this->morphTo();
    }
}
