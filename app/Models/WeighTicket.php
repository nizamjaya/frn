<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeighTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_no',
        'ticket_date',
        'vehicle_no',
        'driver_name',
        'gross_weight',
        'tare_weight',
        'net_weight',
        'material_id',
        'supplier_id',
        'customer_id',
        'warehouse_id',
        'direction',
        'weigh_fee',
        'notes',
        'currency',
        'status',
    ];

    protected $casts = [
        'ticket_date' => 'datetime',
        'gross_weight' => 'decimal:3',
        'tare_weight' => 'decimal:3',
        'net_weight' => 'decimal:3',
        'weigh_fee' => 'decimal:2',
    ];

    public function material()
    {
        return $this->belongsTo(\App\Models\Material::class);
    }

    public function supplier()
    {
        return $this->belongsTo(\App\Models\Supplier::class);
    }

    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Warehouse::class);
    }
}
