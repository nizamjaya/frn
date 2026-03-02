<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceList extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'price_type',
        'price',
        'currency',
        'effective_date',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'effective_date' => 'date',
    ];

    public function material()
    {
        return $this->belongsTo(\App\Models\Material::class);
    }
}

