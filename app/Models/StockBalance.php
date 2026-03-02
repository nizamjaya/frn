<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StockBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'warehouse_id',
        'material_id',
        'quantity_on_hand',
        'avg_cost',
    ];

    protected $casts = [
        'quantity_on_hand' => 'decimal:3',
        'avg_cost' => 'decimal:2',
    ];

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Warehouse::class);
    }

    public function material()
    {
        return $this->belongsTo(\App\Models\Material::class);
    }

    public static function recalcPair(int $warehouseId, int $materialId): void
    {
        $tot = DB::table('inventory_movements')
            ->selectRaw('COALESCE(SUM(quantity),0) as qty_all')
            ->where('warehouse_id', $warehouseId)
            ->where('material_id', $materialId)
            ->first();
        $in = DB::table('inventory_movements')
            ->selectRaw('COALESCE(SUM(CASE WHEN quantity>0 THEN quantity ELSE 0 END),0) as qty_in, COALESCE(SUM(CASE WHEN amount>0 THEN amount ELSE 0 END),0) as amt_in')
            ->where('warehouse_id', $warehouseId)
            ->where('material_id', $materialId)
            ->first();
        $avg = ($in->qty_in > 0) ? round($in->amt_in / $in->qty_in, 2) : 0;
        $existing = self::where(['warehouse_id' => $warehouseId, 'material_id' => $materialId])->first();
        if ($existing) {
            $existing->update([
                'quantity_on_hand' => round($tot->qty_all, 3),
                'avg_cost' => $avg,
            ]);
        } else {
            self::create([
                'warehouse_id' => $warehouseId,
                'material_id' => $materialId,
                'quantity_on_hand' => round($tot->qty_all, 3),
                'avg_cost' => $avg,
            ]);
        }
    }
}

