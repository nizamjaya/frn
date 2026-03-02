<?php

namespace App\Http\Controllers;

use App\Models\StockBalance;
use App\Models\InventoryMovement;
use App\Models\Warehouse;
use App\Models\Material;
use Illuminate\Http\Request;

class StockBalanceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->boolean('recalc')) {
            $pairs = InventoryMovement::select('warehouse_id','material_id')
                ->distinct()->get();
            foreach ($pairs as $p) {
                StockBalance::recalcPair($p->warehouse_id, $p->material_id);
            }
        }
        $warehouse_id = $request->get('warehouse_id');
        $material_id = $request->get('material_id');
        $query = StockBalance::with(['warehouse','material'])->orderBy('warehouse_id')->orderBy('material_id');
        if ($warehouse_id) $query->where('warehouse_id', $warehouse_id);
        if ($material_id) $query->where('material_id', $material_id);
        
        // Calculate Total Value of all stocks matching filter
        // Use clone to avoid modifying the query object for pagination
        $totalValue = (clone $query)->get()->sum(function($item) {
            return $item->quantity_on_hand * $item->avg_cost;
        });

        $balances = $query->paginate(10)->appends($request->query());
        $warehouses = Warehouse::orderBy('name')->get();
        $materials = Material::orderBy('name')->get();
        return view('stock_balances.index', compact('balances','warehouses','materials','warehouse_id','material_id', 'totalValue'));
    }

    public function exportPdf(Request $request)
    {
        $warehouse_id = $request->get('warehouse_id');
        $material_id = $request->get('material_id');
        
        $query = StockBalance::with(['warehouse','material'])->orderBy('warehouse_id')->orderBy('material_id');
        
        if ($warehouse_id) $query->where('warehouse_id', $warehouse_id);
        if ($material_id) $query->where('material_id', $material_id);
        
        $balances = $query->get();
        $totalValue = $balances->sum(function($item) {
            return $item->quantity_on_hand * $item->avg_cost;
        });
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('stock_balances.export_pdf', compact('balances', 'totalValue'));
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('laporan-saldo-stok-' . now()->format('YmdHis') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $warehouse_id = $request->get('warehouse_id');
        $material_id = $request->get('material_id');
        
        $query = StockBalance::with(['warehouse','material'])->orderBy('warehouse_id')->orderBy('material_id');
        
        if ($warehouse_id) $query->where('warehouse_id', $warehouse_id);
        if ($material_id) $query->where('material_id', $material_id);
        
        $balances = $query->get();
        
        $totalValue = $balances->sum(function($item) {
            return $item->quantity_on_hand * $item->avg_cost;
        });

        $filename = 'laporan-saldo-stok-' . now()->format('YmdHis') . '.xls';
        
        return response()->streamDownload(function() use ($balances, $totalValue) {
            echo "<html><body>";
            echo "<table border='1'>";
            echo "<thead><tr><th>Gudang</th><th>Material</th><th>Stok</th><th>Harga Rata-rata</th><th>Total Nilai</th></tr></thead>";
            echo "<tbody>";
            foreach ($balances as $b) {
                $warehouse = optional($b->warehouse)->name;
                $material = optional($b->material)->name;
                $unit = optional($b->material)->unit;
                $qty = number_format($b->quantity_on_hand, 2, ',', '.');
                $avg_cost = number_format($b->avg_cost, 0, ',', '.');
                $total = number_format($b->quantity_on_hand * $b->avg_cost, 0, ',', '.');
                
                echo "<tr>
                    <td>{$warehouse}</td>
                    <td>{$material}</td>
                    <td>{$qty} {$unit}</td>
                    <td>Rp {$avg_cost}</td>
                    <td>Rp {$total}</td>
                </tr>";
            }
            $formattedTotal = number_format($totalValue, 0, ',', '.');
            echo "<tr>
                <td colspan='4' style='text-align: right; font-weight: bold;'>Total Nilai Aset (Semua Halaman)</td>
                <td style='font-weight: bold;'>Rp {$formattedTotal}</td>
            </tr>";
            echo "</tbody></table>";
            echo "</body></html>";
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }
}

