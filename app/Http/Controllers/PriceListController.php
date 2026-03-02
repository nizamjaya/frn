<?php

namespace App\Http\Controllers;

use App\Models\PriceList;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PriceListController extends Controller
{
    public function index(Request $request)
    {
        $this->bootstrapFromTransactionsIfEmpty();
        $date = $request->get('date');
        $type = $request->get('type');
        if (!$date) {
            $latest = PriceList::max('effective_date');
            $date = $latest ?: now()->toDateString();
        }
        $query = PriceList::with('material')->where('effective_date', $date);
        if ($type) {
            $query->where('price_type', $type);
        }
        $prices = $query->orderBy('material_id')->paginate(10)->appends($request->query());
        return view('price_lists.index', compact('prices', 'date', 'type'));
    }

    public function exportPdf(Request $request)
    {
        $date = $request->get('date');
        $type = $request->get('type');
        if (!$date) {
            $latest = PriceList::max('effective_date');
            $date = $latest ?: now()->toDateString();
        }
        
        $query = PriceList::with('material')->where('effective_date', $date);
        if ($type) {
            $query->where('price_type', $type);
        }
        
        $prices = $query->orderBy('material_id')->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('price_lists.export_pdf', compact('prices', 'date', 'type'));
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('laporan-harga-harian-' . now()->format('YmdHis') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $date = $request->get('date');
        $type = $request->get('type');
        if (!$date) {
            $latest = PriceList::max('effective_date');
            $date = $latest ?: now()->toDateString();
        }
        
        $query = PriceList::with('material')->where('effective_date', $date);
        if ($type) {
            $query->where('price_type', $type);
        }
        
        $prices = $query->orderBy('material_id')->get();
        
        $filename = 'laporan-harga-harian-' . now()->format('YmdHis') . '.xls';
        
        return response()->streamDownload(function() use ($prices, $date) {
            echo "<html><body>";
            echo "<table border='1'>";
            echo "<thead><tr><th>Material</th><th>Jenis</th><th>Harga</th><th>Mata Uang</th><th>Tanggal</th></tr></thead>";
            echo "<tbody>";
            foreach ($prices as $p) {
                $material = optional($p->material)->name;
                $type = $p->price_type === 'buy' ? 'Beli' : 'Jual';
                $price = number_format($p->price, 2, ',', '.');
                $currency = $p->currency;
                $effective_date = \Carbon\Carbon::parse($p->effective_date)->format('d/m/Y');
                
                echo "<tr>
                    <td>{$material}</td>
                    <td>{$type}</td>
                    <td>Rp {$price}</td>
                    <td>{$currency}</td>
                    <td>{$effective_date}</td>
                </tr>";
            }
            echo "</tbody></table>";
            echo "</body></html>";
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    public function create()
    {
        $materials = Material::orderBy('name')->get();
        return view('price_lists.create', compact('materials'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'material_id' => ['required', 'integer', 'exists:materials,id'],
            'price_type' => ['required', Rule::in(['buy','sell'])],
            'price' => ['required', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:10'],
            'effective_date' => ['required', 'date'],
        ]);
        PriceList::create($data);
        return redirect()->route('price-lists.index', ['date' => $data['effective_date'], 'type' => $data['price_type']]);
    }

    public function edit(PriceList $price_list)
    {
        $materials = Material::orderBy('name')->get();
        return view('price_lists.edit', compact('price_list', 'materials'));
    }

    public function update(Request $request, PriceList $price_list)
    {
        $data = $request->validate([
            'material_id' => ['required', 'integer', 'exists:materials,id'],
            'price_type' => ['required', Rule::in(['buy','sell'])],
            'price' => ['required', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:10'],
            'effective_date' => ['required', 'date'],
        ]);
        $price_list->update($data);
        return redirect()->route('price-lists.index', ['date' => $data['effective_date'], 'type' => $data['price_type']]);
    }

    public function destroy(PriceList $price_list)
    {
        $price_list->delete();
        return redirect()->route('price-lists.index');
    }

    private function bootstrapFromTransactionsIfEmpty(): void
    {
        if (PriceList::count() > 0) {
            return;
        }

        $purchaseRows = DB::table('purchase_items')
            ->join('purchases', 'purchase_items.purchase_id', '=', 'purchases.id')
            ->select(
                'purchase_items.material_id',
                'purchases.purchase_date as effective_date',
                DB::raw("'buy' as price_type"),
                DB::raw('MAX(purchase_items.unit_price) as price')
            )
            ->groupBy('purchase_items.material_id', 'purchases.purchase_date')
            ->get();

        foreach ($purchaseRows as $row) {
            PriceList::updateOrCreate(
                [
                    'material_id' => $row->material_id,
                    'price_type' => $row->price_type,
                    'effective_date' => $row->effective_date,
                ],
                [
                    'price' => $row->price,
                    'currency' => 'IDR',
                ]
            );
        }

        $saleRows = DB::table('sales_items')
            ->join('sales', 'sales_items.sale_id', '=', 'sales.id')
            ->select(
                'sales_items.material_id',
                'sales.sale_date as effective_date',
                DB::raw("'sell' as price_type"),
                DB::raw('MAX(sales_items.unit_price) as price')
            )
            ->groupBy('sales_items.material_id', 'sales.sale_date')
            ->get();

        foreach ($saleRows as $row) {
            PriceList::updateOrCreate(
                [
                    'material_id' => $row->material_id,
                    'price_type' => $row->price_type,
                    'effective_date' => $row->effective_date,
                ],
                [
                    'price' => $row->price,
                    'currency' => 'IDR',
                ]
            );
        }
    }
}
