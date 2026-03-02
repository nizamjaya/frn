@extends('layouts.app')

@section('title', 'Edit Penjualan')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<style>
    .ts-control { padding: 0.5rem 0.75rem; border-radius: 0.5rem; border-color: #e2e8f0; }
    .dark .ts-control { background-color: #1e293b; border-color: #334155; color: #f1f5f9; }
    .dark .ts-wrapper.single .ts-control { background-color: #1e293b; border: 1px solid #334155; }
    .dark .ts-dropdown { background-color: #1e293b; border: 1px solid #334155; color: #f1f5f9; }
    .dark .ts-dropdown .option { color: #f1f5f9; }
    .dark .ts-dropdown .active { background-color: #334155; color: #f1f5f9; }
    .ts-wrapper.form-select .ts-control { border: 1px solid #e2e8f0; padding: 0.5rem 0.75rem; box-shadow: none; }
</style>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                Edit Penjualan #{{ $sale->invoice_number ?? $sale->number }}
            </h2>
            <ol class="mt-1 flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-slate-700 dark:hover:text-slate-300 transition-colors">Beranda</a>
                </li>
                <li class="text-slate-400 dark:text-slate-600">/</li>
                <li>
                    <a href="{{ route('sales.index') }}" class="hover:text-slate-700 dark:hover:text-slate-300 transition-colors">Penjualan</a>
                </li>
                <li class="text-slate-400 dark:text-slate-600">/</li>
                <li class="font-medium text-slate-900 dark:text-slate-100">Edit</li>
            </ol>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 gap-6">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900">
            <form action="{{ route('sales.update', $sale->id) }}" method="POST" id="saleForm">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal</label>
                        <input type="date" name="sale_date" 
                               class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('sale_date') border-red-500 @enderror" 
                               value="{{ old('sale_date', $sale->sale_date) }}" required>
                        @error('sale_date')<div class="text-xs text-red-500">{{ $message }}</div>@enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Customer</label>
                        <select name="customer_id" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('customer_id') border-red-500 @enderror" required>
                            <option value="">- Pilih Customer -</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" @selected(old('customer_id', $sale->customer_id) == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('customer_id')<div class="text-xs text-red-500">{{ $message }}</div>@enderror
                        <div id="customerBalanceDisplay" class="text-xs font-medium text-slate-500 mt-1"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Gudang</label>
                        <select name="warehouse_id" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('warehouse_id') border-red-500 @enderror">
                            <option value="">-- Pilih Gudang --</option>
                            @foreach($warehouses as $w)
                                <option value="{{ $w->id }}" @selected(old('warehouse_id', $sale->warehouse_id) == $w->id)>{{ $w->name }}</option>
                            @endforeach
                        </select>
                        @error('warehouse_id')<div class="text-xs text-red-500">{{ $message }}</div>@enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Status</label>
                        <select name="status" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('status') border-red-500 @enderror">
                            <option value="draft" @selected(old('status', $sale->status) == 'draft')>Draft</option>
                            <option value="partial" @selected(old('status', $sale->status) == 'partial')>Dibayar Sebagian</option>
                            <option value="paid" @selected(old('status', $sale->status) == 'paid')>Lunas</option>
                        </select>
                        @error('status')<div class="text-xs text-red-500">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mt-4 space-y-2">
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Keterangan</label>
                    <input type="text" name="notes" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('notes') border-red-500 @enderror" value="{{ old('notes', $sale->notes) }}">
                    @error('notes')<div class="text-xs text-red-500">{{ $message }}</div>@enderror
                </div>

                <div class="mt-8">
                    <label class="text-base font-medium text-slate-900 dark:text-slate-100 mb-4 block">Item Penjualan</label>
                    <div id="items" class="space-y-4">
                        @foreach($sale->items as $index => $item)
                        <div class="sale-item-row grid grid-cols-1 gap-4 md:grid-cols-12 items-end border-b border-slate-100 pb-4 dark:border-slate-800">
                            <div class="md:col-span-4 space-y-1">
                                <label class="text-xs font-medium text-slate-500">Material</label>
                                <select name="items[{{ $index }}][material_id]" class="tom-select-init block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" required>
                                    <option value="">Cari Material...</option>
                                    @foreach($materials as $m)
                                        <option value="{{ $m->id }}" @selected($item->material_id == $m->id)>{{ $m->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2 space-y-1">
                                <label class="text-xs font-medium text-slate-500">Berat (kg)</label>
                                <input type="number" step="0.001" min="0.001" name="items[{{ $index }}][quantity_weight]" class="qty block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" value="{{ $item->quantity_weight }}" oninput="calcRow(this)" required>
                            </div>
                            <div class="md:col-span-2 space-y-1">
                                <label class="text-xs font-medium text-slate-500">Harga/kg</label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-slate-500 sm:text-sm">Rp</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="items[{{ $index }}][unit_price]" class="price block w-full rounded-lg border-slate-200 bg-slate-50 pl-10 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" value="{{ $item->unit_price }}" oninput="calcRow(this)" required>
                                </div>
                            </div>
                            <div class="md:col-span-3 space-y-1">
                                <label class="text-xs font-medium text-slate-500">Subtotal</label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-slate-500 sm:text-sm">Rp</span>
                                    </div>
                                    <input type="text" name="items[{{ $index }}][amount_display]" class="subtotal-display block w-full rounded-lg border-slate-200 bg-slate-100 pl-10 text-sm text-slate-500 focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-400 cursor-not-allowed" value="{{ number_format($item->amount, 0, ',', '.') }}" readonly>
                                    <input type="hidden" name="items[{{ $index }}][amount]" class="subtotal" value="{{ $item->amount }}">
                                </div>
                            </div>
                            <div class="md:col-span-1">
                                <button type="button" class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white p-2 text-red-600 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-200 focus:ring-offset-2 dark:border-red-900/30 dark:bg-slate-800 dark:text-red-400 dark:hover:bg-red-900/20 w-full" onclick="deleteRow(this)" title="Hapus">
                                    <x-icons.trash class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" class="mt-4 inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 transition-colors" onclick="addItem()">
                        <x-icons.plus class="h-4 w-4" />
                        Tambah Baris
                    </button>
                </div>

                <div class="mt-8 flex justify-end">
                    <div class="w-full md:w-1/2 lg:w-1/3 rounded-xl bg-slate-50 p-6 dark:bg-slate-800/50">
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm text-slate-600 dark:text-slate-400">
                                <span>Total Berat:</span>
                                <span id="totalWeightDisplay" class="font-medium text-slate-900 dark:text-slate-100">{{ $sale->total_weight }} kg</span>
                            </div>
                            <div class="flex justify-between text-sm text-slate-600 dark:text-slate-400">
                                <span>Subtotal:</span>
                                <span id="subtotalDisplay" class="font-medium text-slate-900 dark:text-slate-100">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="border-t border-slate-200 pt-3 dark:border-slate-700 flex justify-between items-center">
                                <span class="text-base font-semibold text-slate-900 dark:text-slate-100">Total Nota:</span>
                                <span id="totalAmountDisplay" class="text-xl font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <a href="{{ route('sales.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-colors" id="btnSubmit">
                        <x-icons.check class="h-4 w-4" />
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('saleForm');
        form.addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmit');
            if(btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="animate-spin inline-block w-4 h-4 border-[2px] border-current border-t-transparent text-white rounded-full mr-2" role="status" aria-label="loading"></span>Menyimpan...';
            }
        });

        // Initialize TomSelect for existing selects
        document.querySelectorAll('.tom-select-init').forEach(el => {
            new TomSelect(el, {
                create: false,
                sortField: { field: "text", direction: "asc" },
                placeholder: 'Cari Material...',
                plugins: ['dropdown_input'],
            });
        });

        // Customer change event
        const customerSelect = document.querySelector('select[name="customer_id"]');
        if (customerSelect) {
            customerSelect.addEventListener('change', function() {
                checkCustomerBalance(this.value);
            });
            // Check initial value
            if (customerSelect.value) {
                checkCustomerBalance(customerSelect.value);
            }
        }
        
        // Recalculate totals on load to ensure consistency
        calcTotals();
    });

    function checkCustomerBalance(customerId) {
        const balanceDisplay = document.getElementById('customerBalanceDisplay');
        if (!customerId) {
            balanceDisplay.textContent = '';
            return;
        }

        fetch(`{{ route('sales.customer-balance', '') }}/${customerId}`)
            .then(response => response.json())
            .then(data => {
                const balance = parseFloat(data.balance);
                const formattedBalance = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(balance);
                balanceDisplay.textContent = 'Saldo Hutang: Rp ' + formattedBalance;
                
                // Remove previous color classes
                balanceDisplay.classList.remove('text-red-500', 'text-slate-500', 'text-green-500');
                
                if (balance > 0) {
                   balanceDisplay.classList.add('text-red-500');
                } else {
                   balanceDisplay.classList.add('text-slate-500');
                }
            })
            .catch(error => console.error('Error fetching balance:', error));
    }

    let idx = {{ count($sale->items) + 1 }};
    function addItem() {
        const container = document.getElementById('items');
        const row = document.createElement('div');
        row.className = 'sale-item-row grid grid-cols-1 gap-4 md:grid-cols-12 items-end border-b border-slate-100 pb-4 dark:border-slate-800';
        row.innerHTML = `
            <div class="md:col-span-4 space-y-1">
                <label class="text-xs font-medium text-slate-500">Material</label>
                <select name="items[${idx}][material_id]" class="tom-select-init block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" required>
                    <option value="">Cari Material...</option>
                    @foreach($materials as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 space-y-1">
                <label class="text-xs font-medium text-slate-500">Berat (kg)</label>
                <input type="number" step="0.001" min="0.001" name="items[${idx}][quantity_weight]" class="qty block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" oninput="calcRow(this)" required>
            </div>
            <div class="md:col-span-2 space-y-1">
                <label class="text-xs font-medium text-slate-500">Harga/kg</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <span class="text-slate-500 sm:text-sm">Rp</span>
                    </div>
                    <input type="number" step="0.01" min="0" name="items[${idx}][unit_price]" class="price block w-full rounded-lg border-slate-200 bg-slate-50 pl-10 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" oninput="calcRow(this)" required>
                </div>
            </div>
            <div class="md:col-span-3 space-y-1">
                <label class="text-xs font-medium text-slate-500">Subtotal</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <span class="text-slate-500 sm:text-sm">Rp</span>
                    </div>
                    <input type="text" name="items[${idx}][amount_display]" class="subtotal-display block w-full rounded-lg border-slate-200 bg-slate-100 pl-10 text-sm text-slate-500 focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-400 cursor-not-allowed" readonly>
                    <input type="hidden" name="items[${idx}][amount]" class="subtotal">
                </div>
            </div>
            <div class="md:col-span-1">
                <button type="button" class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white p-2 text-red-600 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-200 focus:ring-offset-2 dark:border-red-900/30 dark:bg-slate-800 dark:text-red-400 dark:hover:bg-red-900/20 w-full" onclick="deleteRow(this)" title="Hapus">
                    <x-icons.trash class="h-4 w-4" />
                </button>
            </div>
        `;
        container.appendChild(row);
        
        // Initialize TomSelect for the new row
        new TomSelect(row.querySelector('.tom-select-init'), {
            create: false,
            sortField: { field: "text", direction: "asc" },
            placeholder: 'Cari Material...',
            plugins: ['dropdown_input'],
        });

        idx++;
    }

    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(number);
    };

    function calcRow(el) {
        const row = el.closest('.sale-item-row');
        const qty = parseFloat(row.querySelector('.qty')?.value || 0);
        const price = parseFloat(row.querySelector('.price')?.value || 0);
        const subtotal = qty * price;
        
        const subDisplayEl = row.querySelector('.subtotal-display');
        const subEl = row.querySelector('.subtotal');
        
        if (subDisplayEl) subDisplayEl.value = subtotal ? formatRupiah(subtotal) : '';
        if (subEl) subEl.value = subtotal ? subtotal.toFixed(2) : '';

        calcTotals();
    }

    function calcTotals() {
        let totalWeight = 0;
        let subtotal = 0;

        document.querySelectorAll('.sale-item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty')?.value || 0);
            const price = parseFloat(row.querySelector('.price')?.value || 0);
            totalWeight += qty;
            subtotal += (qty * price);
        });

        const totalAmount = subtotal;

        const totalWeightEl = document.getElementById('totalWeightDisplay');
        const subtotalEl = document.getElementById('subtotalDisplay');
        const totalAmountEl = document.getElementById('totalAmountDisplay');

        if (totalWeightEl) totalWeightEl.textContent = totalWeight.toLocaleString('id-ID') + ' kg';
        if (subtotalEl) subtotalEl.textContent = 'Rp ' + formatRupiah(subtotal);
        if (totalAmountEl) totalAmountEl.textContent = 'Rp ' + formatRupiah(totalAmount);
    }

    function deleteRow(btn) {
        const row = btn.closest('.sale-item-row');
        if (row) {
            // Destroy TomSelect instance if exists
            const select = row.querySelector('.tom-select-init');
            if (select && select.tomselect) {
                select.tomselect.destroy();
            }
            row.remove();
            calcTotals();
        }
    }
</script>
@endsection
