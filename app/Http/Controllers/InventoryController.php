<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Warehouse;
use App\Models\Material;
use App\Models\StockBalance;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $type = $request->get('type');
        $warehouse_id = $request->get('warehouse_id');
        $material_id = $request->get('material_id');

        $query = InventoryMovement::with(['material', 'warehouse'])->orderByDesc('movement_date')->orderByDesc('id');
        if ($from) $query->whereDate('movement_date', '>=', $from);
        if ($to) $query->whereDate('movement_date', '<=', $to);
        if ($type) $query->where('movement_type', $type);
        if ($warehouse_id) $query->where('warehouse_id', $warehouse_id);
        if ($material_id) $query->where('material_id', $material_id);

        $movements = $query->paginate(10)->appends($request->query());
        $warehouses = Warehouse::orderBy('name')->get();
        $materials = Material::orderBy('name')->get();
        return view('inventory.index', compact('movements', 'warehouses', 'materials', 'from', 'to', 'type', 'warehouse_id', 'material_id'));
    }

    public function exportPdf(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $type = $request->get('type');
        $warehouse_id = $request->get('warehouse_id');
        $material_id = $request->get('material_id');

        $query = InventoryMovement::with(['material', 'warehouse'])->orderByDesc('movement_date')->orderByDesc('id');
        if ($from) $query->whereDate('movement_date', '>=', $from);
        if ($to) $query->whereDate('movement_date', '<=', $to);
        if ($type) $query->where('movement_type', $type);
        if ($warehouse_id) $query->where('warehouse_id', $warehouse_id);
        if ($material_id) $query->where('material_id', $material_id);

        $movements = $query->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('inventory.export_pdf', compact('movements', 'from', 'to'));
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('laporan-mutasi-stok-' . now()->format('YmdHis') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $type = $request->get('type');
        $warehouse_id = $request->get('warehouse_id');
        $material_id = $request->get('material_id');

        $query = InventoryMovement::with(['material', 'warehouse'])->orderByDesc('movement_date')->orderByDesc('id');
        if ($from) $query->whereDate('movement_date', '>=', $from);
        if ($to) $query->whereDate('movement_date', '<=', $to);
        if ($type) $query->where('movement_type', $type);
        if ($warehouse_id) $query->where('warehouse_id', $warehouse_id);
        if ($material_id) $query->where('material_id', $material_id);

        $movements = $query->get();
        
        $filename = 'laporan-mutasi-stok-' . now()->format('YmdHis') . '.xls';
        
        return response()->streamDownload(function() use ($movements) {
            echo "<html><body>";
            echo "<table border='1'>";
            echo "<thead><tr><th>Tanggal</th><th>Gudang</th><th>Material</th><th>Tipe</th><th>Jumlah</th><th>Biaya Satuan</th><th>Total</th><th>Catatan</th></tr></thead>";
            echo "<tbody>";
            foreach ($movements as $mv) {
                $date = $mv->movement_date->format('d/m/Y');
                $warehouse = optional($mv->warehouse)->name;
                $material = optional($mv->material)->name;
                $unit = optional($mv->material)->unit;
                $type = $mv->movement_type;
                $qty = number_format($mv->quantity, 2, ',', '.');
                $unit_cost = number_format($mv->unit_cost, 0, ',', '.');
                $amount = number_format($mv->amount, 0, ',', '.');
                $notes = $mv->notes;
                
                echo "<tr>
                    <td>{$date}</td>
                    <td>{$warehouse}</td>
                    <td>{$material}</td>
                    <td>{$type}</td>
                    <td>{$qty} {$unit}</td>
                    <td>Rp {$unit_cost}</td>
                    <td>Rp {$amount}</td>
                    <td>{$notes}</td>
                </tr>";
            }
            echo "</tbody></table>";
            echo "</body></html>";
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    public function show(InventoryMovement $inventory)
    {
        return view('inventory.show', ['movement' => $inventory]);
    }

    public function create()
    {
        $warehouses = Warehouse::orderBy('name')->get();
        $materials = Material::orderBy('name')->get();
        return view('inventory.create', compact('warehouses', 'materials'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'movement_date' => ['required', 'date'],
            'warehouse_id' => ['required', 'integer', 'exists:warehouses,id'],
            'material_id' => ['required', 'integer', 'exists:materials,id'],
            'quantity' => ['required', 'numeric'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'movement_type' => ['required', 'string', 'in:IN,OUT,ADJ'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        $qty = $data['quantity'];
        if ($data['movement_type'] === 'OUT') {
            $qty = -1 * abs($qty);
        }
        $unit = $data['unit_cost'] ?? 0;
        $amount = round($qty * $unit, 2);
        $mv = InventoryMovement::create([
            'movement_date' => $data['movement_date'],
            'warehouse_id' => $data['warehouse_id'],
            'material_id' => $data['material_id'],
            'quantity' => $qty,
            'unit_cost' => $unit,
            'amount' => $amount,
            'movement_type' => $data['movement_type'],
            'reference_type' => null,
            'reference_id' => null,
            'notes' => $data['notes'],
            'user_id' => auth()->id(),
        ]);
        StockBalance::recalcPair($mv->warehouse_id, $mv->material_id);
        return redirect()->route('inventory.index');
    }

    public function edit(InventoryMovement $inventory)
    {
        if (!empty($inventory->reference_type)) {
            return redirect()->route('inventory.index');
        }
        $warehouses = Warehouse::orderBy('name')->get();
        $materials = Material::orderBy('name')->get();
        return view('inventory.edit', ['movement' => $inventory, 'warehouses' => $warehouses, 'materials' => $materials]);
    }

    public function update(Request $request, InventoryMovement $inventory)
    {
        if (!empty($inventory->reference_type)) {
            return redirect()->route('inventory.index');
        }
        $data = $request->validate([
            'movement_date' => ['required', 'date'],
            'warehouse_id' => ['required', 'integer', 'exists:warehouses,id'],
            'material_id' => ['required', 'integer', 'exists:materials,id'],
            'quantity' => ['required', 'numeric'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'movement_type' => ['required', 'string', 'in:IN,OUT,ADJ'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        $qty = $data['quantity'];
        if ($data['movement_type'] === 'OUT') {
            $qty = -1 * abs($qty);
        }
        $unit = $data['unit_cost'] ?? 0;
        $amount = round($qty * $unit, 2);
        $inventory->update([
            'movement_date' => $data['movement_date'],
            'warehouse_id' => $data['warehouse_id'],
            'material_id' => $data['material_id'],
            'quantity' => $qty,
            'unit_cost' => $unit,
            'amount' => $amount,
            'movement_type' => $data['movement_type'],
            'notes' => $data['notes'],
        ]);
        StockBalance::recalcPair($inventory->warehouse_id, $inventory->material_id);
        return redirect()->route('inventory.index');
    }

    public function destroy(InventoryMovement $inventory)
    {
        if (!empty($inventory->reference_type)) {
            return redirect()->route('inventory.index');
        }
        $wid = $inventory->warehouse_id;
        $mid = $inventory->material_id;
        $inventory->delete();
        StockBalance::recalcPair($wid, $mid);
        return redirect()->route('inventory.index');
    }
}
