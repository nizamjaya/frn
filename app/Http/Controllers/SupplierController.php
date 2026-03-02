<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class SupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view_suppliers')->only(['index', 'show']);
        $this->middleware('can:create_suppliers')->only(['create', 'store']);
        $this->middleware('can:edit_suppliers')->only(['edit', 'update']);
        $this->middleware('can:delete_suppliers')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = Supplier::orderBy('name');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $suppliers = $query->paginate(10)->appends($request->query());
        
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $data['code'] = $this->makeCode('SUP');
        Supplier::create($data);
        
        return redirect()->route('suppliers.index')
            ->with('success', '✨ Supplier berhasil ditambahkan!');
    }

    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('suppliers', 'code')->ignore($supplier->id)],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $supplier->update($data);
        
        return redirect()->route('suppliers.index')
            ->with('success', '✏️ Supplier berhasil diperbarui!');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        
        return redirect()->route('suppliers.index')
            ->with('success', '🗑️ Supplier berhasil dihapus!');
    }

    private function makeCode(string $prefix): string
    {
        do {
            $code = $prefix . '-' . date('ymd') . '-' . Str::upper(Str::random(5));
        } while (Supplier::where('code', $code)->exists());
        return $code;
    }
}
