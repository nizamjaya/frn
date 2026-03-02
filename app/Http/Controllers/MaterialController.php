<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class MaterialController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view_materials')->only(['index', 'show', 'exportPdf', 'exportExcel']);
        $this->middleware('can:create_materials')->only(['create', 'store']);
        $this->middleware('can:edit_materials')->only(['edit', 'update']);
        $this->middleware('can:delete_materials')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $query = Material::with('category');

        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->get('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($request->has('active') && $request->active !== '') {
            $query->where('active', $request->boolean('active'));
        }

        $materials = $query->orderBy('name')->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        
        // Handle AJAX request for real-time filtering
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('materials._partials.table', compact('materials'));
        }
        
        return view('materials.index', compact('materials', 'categories'));
    }

    public function exportPdf(Request $request)
    {
        $query = Material::with('category');

        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->get('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($request->has('active') && $request->active !== '') {
            $query->where('active', $request->boolean('active'));
        }

        $materials = $query->orderBy('name')->get();
        
        $pdf = Pdf::loadView('materials.export_pdf', compact('materials'));
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('laporan-material-' . now()->format('YmdHis') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Material::with('category');

        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->get('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($request->has('active') && $request->active !== '') {
            $query->where('active', $request->boolean('active'));
        }

        $materials = $query->orderBy('name')->get();

        $filename = 'laporan-material-' . now()->format('YmdHis') . '.xls';
        
        return response()->streamDownload(function() use ($materials) {
            echo "<html><body>";
            echo "<table border='1'>";
            echo "<thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Unit</th><th>Status</th></tr></thead>";
            echo "<tbody>";
            foreach ($materials as $m) {
                $status = $m->active ? 'Aktif' : 'Tidak Aktif';
                $category = htmlspecialchars(optional($m->category)->name ?? '', ENT_QUOTES, 'UTF-8');
                $code = htmlspecialchars($m->code, ENT_QUOTES, 'UTF-8');
                $name = htmlspecialchars($m->name, ENT_QUOTES, 'UTF-8');
                $unit = htmlspecialchars($m->unit, ENT_QUOTES, 'UTF-8');
                
                echo "<tr>
                    <td>{$code}</td>
                    <td>{$name}</td>
                    <td>{$category}</td>
                    <td>{$unit}</td>
                    <td>{$status}</td>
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
        $categories = Category::orderBy('name')->get();
        return view('materials.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'unit' => ['required', 'string', 'max:20'],
            'active' => ['nullable', 'boolean'],
        ]);

        $data['code'] = $this->makeCode('MAT');
        $data['active'] = $request->boolean('active');
        Material::create($data);
        return redirect()->route('materials.index');
    }

    public function edit(Material $material)
    {
        $categories = Category::orderBy('name')->get();
        return view('materials.edit', compact('material', 'categories'));
    }

    public function update(Request $request, Material $material)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('materials', 'code')->ignore($material->id)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'unit' => ['required', 'string', 'max:20'],
            'active' => ['nullable', 'boolean'],
        ]);

        $data['active'] = $request->boolean('active');
        $material->update($data);
        return redirect()->route('materials.index');
    }

    public function destroy(Material $material)
    {
        $material->delete();
        return redirect()->route('materials.index');
    }

    private function makeCode(string $prefix): string
    {
        do {
            $code = $prefix . '-' . date('ymd') . '-' . Str::upper(Str::random(5));
        } while (Material::where('code', $code)->exists());
        return $code;
    }
}
