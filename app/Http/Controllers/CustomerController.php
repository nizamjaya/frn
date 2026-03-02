<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view_customers')->only(['index', 'show']);
        $this->middleware('can:create_customers')->only(['create', 'store']);
        $this->middleware('can:edit_customers')->only(['edit', 'update']);
        $this->middleware('can:delete_customers')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = Customer::orderBy('name');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $customers = $query->paginate(10)->appends($request->query());
        
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'credit_limit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $data['code'] = $this->makeCode('CUS');
        $data['credit_limit'] = $data['credit_limit'] ?? 0;
        Customer::create($data);
        
        return redirect()->route('customers.index')
            ->with('success', '✨ Customer berhasil ditambahkan!');
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('customers', 'code')->ignore($customer->id)],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'credit_limit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $data['credit_limit'] = $data['credit_limit'] ?? 0;
        $customer->update($data);
        
        return redirect()->route('customers.index')
            ->with('success', '✏️ Customer berhasil diperbarui!');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        
        return redirect()->route('customers.index')
            ->with('success', '🗑️ Customer berhasil dihapus!');
    }

    private function makeCode(string $prefix): string
    {
        do {
            $code = $prefix . '-' . date('ymd') . '-' . Str::upper(Str::random(5));
        } while (Customer::where('code', $code)->exists());
        return $code;
    }
}
