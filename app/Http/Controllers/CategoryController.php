<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function exportPdf()
    {
        $categories = Category::orderBy('name')->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('categories.export_pdf', compact('categories'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf->download('laporan-kategori-' . now()->format('YmdHis') . '.pdf');
    }

    public function exportExcel()
    {
        $categories = Category::orderBy('name')->get();
        $filename = 'laporan-kategori-' . now()->format('YmdHis') . '.xls';

        return response()->streamDownload(function() use ($categories) {
            echo "<html><body>";
            echo "<table border='1'>";
            echo "<thead><tr><th>No</th><th>Nama Kategori</th><th>Deskripsi</th></tr></thead>";
            echo "<tbody>";
            foreach ($categories as $index => $category) {
                $no = $index + 1;
                $name = htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8');
                $desc = htmlspecialchars($category->description ?? '', ENT_QUOTES, 'UTF-8');
                echo "<tr>
                    <td>{$no}</td>
                    <td>{$name}</td>
                    <td>{$desc}</td>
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
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Category::create($data);
        return redirect()->route('categories.index');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category->update($data);
        return redirect()->route('categories.index');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index');
    }
}

