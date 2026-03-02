<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $table = 'sales_items';

    protected $fillable = [
        'sale_id',
        'material_id',
        'weigh_ticket_id',
        'quantity_weight',
        'unit_price',
        'amount',
    ];

    protected $casts = [
        'quantity_weight' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function material()
    {
        return $this->belongsTo(\App\Models\Material::class);
    }
}
