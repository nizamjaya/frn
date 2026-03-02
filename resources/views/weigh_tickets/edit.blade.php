@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Tiket Timbangan</h1>
                <div class="text-sm text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-2">
                    <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Beranda</a>
                    <span class="text-slate-300">/</span>
                    <a href="{{ route('weigh-tickets.index') }}" class="hover:text-blue-600 transition-colors">Tiket Timbangan</a>
                    <span class="text-slate-300">/</span>
                    <span class="text-slate-800 dark:text-slate-200">Edit</span>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('weigh-tickets.update', $weigh_ticket) }}" method="POST" id="weigh-ticket-form">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left Column: Main Info --}}
            <div class="lg:col-span-2 space-y-6">
                <!-- Informasi Utama -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
                    <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="font-bold text-lg text-slate-800 dark:text-white">Informasi Utama</h3>
                    </div>
                    <div class="p-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Tanggal & Waktu <span class="text-red-500">*</span>
                                </label>
                                <input type="datetime-local" name="ticket_date" 
                                    class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('ticket_date') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                                    value="{{ old('ticket_date', $weigh_ticket->ticket_date->format('Y-m-d\TH:i')) }}" required>
                                @error('ticket_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Arah 
                                </label>
                                <select name="direction" id="direction-select" onchange="toggleParty()" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('direction') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                                    <option value="IN" {{ old('direction', $weigh_ticket->direction) == 'IN' ? 'selected' : '' }}>Masuk (IN)</option>
                                    <option value="OUT" {{ old('direction', $weigh_ticket->direction) == 'OUT' ? 'selected' : '' }}>Keluar (OUT)</option>
                                </select>
                                @error('direction')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    No. Kendaraan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="vehicle_no" 
                                    class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('vehicle_no') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                                    value="{{ old('vehicle_no', $weigh_ticket->vehicle_no) }}" placeholder="Contoh: KB 1234 AB" required>
                                @error('vehicle_no')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Nama Supir 
                                </label>
                                <input type="text" name="driver_name" 
                                    class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('driver_name') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                                    value="{{ old('driver_name', $weigh_ticket->driver_name) }}" placeholder="Nama Supir">
                                @error('driver_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Barang & Pihak Terkait -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
                    <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="font-bold text-lg text-slate-800 dark:text-white">Detail Barang & Pihak Terkait</h3>
                    </div>
                    <div class="p-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Material
                                </label>
                                <select name="material_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('material_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                                    <option value="">-- Pilih Material --</option>
                                    @foreach($materials as $m)
                                        <option value="{{ $m->id }}" {{ old('material_id', $weigh_ticket->material_id) == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                                    @endforeach
                                </select>
                                @error('material_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Gudang <span class="text-red-500">*</span>
                                </label>
                                <select name="warehouse_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('warehouse_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" required>
                                    <option value="">-- Pilih Gudang --</option>
                                    @foreach($warehouses as $w)
                                        <option value="{{ $w->id }}" {{ old('warehouse_id', $weigh_ticket->warehouse_id) == $w->id ? 'selected' : '' }}>{{ $w->name }}</option>
                                    @endforeach
                                </select>
                                @error('warehouse_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            
                            {{-- Conditional Supplier/Customer --}}
                            <div id="supplier-wrapper" style="display: none;">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Supplier (Asal Barang) 
                                </label>
                                <select name="supplier_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('supplier_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach($suppliers as $s)
                                        <option value="{{ $s->id }}" {{ old('supplier_id', $weigh_ticket->supplier_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            
                            <div id="customer-wrapper" style="display: none;">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Customer (Tujuan Barang) <span class="text-red-500">*</span>
                                </label>
                                <select name="customer_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('customer_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                                    <option value="">-- Pilih Customer --</option>
                                    @foreach($customers as $c)
                                        <option value="{{ $c->id }}" {{ old('customer_id', $weigh_ticket->customer_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                @error('customer_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Berat -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
                    <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="font-bold text-lg text-slate-800 dark:text-white">Data Berat</h3>
                    </div>
                    <div class="p-5">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Bruto (Kg) 
                                </label>
                                <div class="relative rounded-lg shadow-sm">
                                    <input type="number" step="0.01" min="0" name="gross_weight" id="gross_weight" 
                                        class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white pr-10 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('gross_weight') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                                        value="{{ old('gross_weight', $weigh_ticket->gross_weight) }}" oninput="recalcNetto()">
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                        <span class="text-slate-500 sm:text-sm">kg</span>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Berat Timbang Isi</p>
                                @error('gross_weight')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Tara (Kg) 
                                </label>
                                <div class="relative rounded-lg shadow-sm">
                                    <input type="number" step="0.01" min="0" name="tare_weight" id="tare_weight" 
                                        class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white pr-10 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('tare_weight') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                                        value="{{ old('tare_weight', $weigh_ticket->tare_weight) }}" oninput="recalcNetto()">
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                        <span class="text-slate-500 sm:text-sm">kg</span>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Berat Timbang Kosong</p>
                                @error('tare_weight')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Netto (Kg)
                                </label>
                                <div class="relative rounded-lg shadow-sm">
                                    <input type="number" step="0.01" name="net_weight" id="net_weight" 
                                        class="block w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white font-bold text-lg pr-10 shadow-sm sm:text-sm cursor-not-allowed" 
                                        value="{{ old('net_weight', $weigh_ticket->net_weight) }}" readonly>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                        <span class="text-slate-500 sm:text-sm">kg</span>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Otomatis (Bruto - Tara)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Financial & Status --}}
            <div class="space-y-6">
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
                    <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="font-bold text-lg text-slate-800 dark:text-white">Keuangan & Status</h3>
                    </div>
                    <div class="p-5 space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                Biaya Timbangan
                            </label>
                            <div class="relative rounded-lg shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <span class="text-slate-500 sm:text-sm">Rp</span>
                                </div>
                                <input type="number" step="1" min="0" name="weigh_fee" 
                                    class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white pl-10 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('weigh_fee') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                                    value="{{ old('weigh_fee', $weigh_ticket->weigh_fee) }}">
                            </div>
                            @error('weigh_fee')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                Status Pembayaran
                            </label>
                            <select name="status" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('status') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                                <option value="draft" {{ old('status', $weigh_ticket->status) == 'draft' ? 'selected' : '' }}>Draft (Belum Selesai)</option>
                                <option value="paid" {{ old('status', $weigh_ticket->status) == 'paid' ? 'selected' : '' }}>Lunas</option>
                            </select>
                            @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                Akun Kas (Jika Lunas)
                            </label>
                            <select name="cash_account_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('cash_account_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                                <option value="">-- Pilih Akun Kas --</option>
                                @foreach($cashAccounts as $acc)
                                    <option value="{{ $acc->id }}" {{ old('cash_account_id', $currentCashAccountId) == $acc->id ? 'selected' : '' }}>
                                        {{ $acc->code }} - {{ $acc->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="mt-1.5 flex items-start gap-1.5 text-xs text-slate-500">
                                <x-icon name="info-circle" class="w-4 h-4 text-blue-500 mt-0.5" /> 
                                <span>Default: 1-105 Celengan</span>
                            </div>
                            @error('cash_account_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                Keterangan
                            </label>
                            <textarea name="notes" rows="3" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('notes') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" placeholder="Catatan tambahan...">{{ old('notes', $weigh_ticket->notes) }}</textarea>
                            @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-700/50 px-5 py-4 rounded-b-xl border-t border-slate-200 dark:border-slate-700">
                        <div class="flex justify-between items-center">
                            <a href="{{ route('weigh-tickets.index') }}" class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-colors" id="btn-submit">
                                <x-icon name="device-floppy" class="w-4 h-4 mr-2" />
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('weigh-ticket-form').addEventListener('submit', function() {
        const btn = document.getElementById('btn-submit');
        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menyimpan...';
    });

    function recalcNetto(isTypingNetto) {
        if (isTypingNetto) return;
        
        const g = parseFloat(document.getElementById('gross_weight').value) || 0;
        const t = parseFloat(document.getElementById('tare_weight').value) || 0;
        
        if (g >= 0) {
            const n = Math.max(0, g - t);
            document.getElementById('net_weight').value = n.toFixed(2);
        }
    }

    function toggleParty() {
        const dir = document.getElementById('direction-select').value;
        const supplierWrapper = document.getElementById('supplier-wrapper');
        const customerWrapper = document.getElementById('customer-wrapper');
        
        if (dir === 'IN') {
            supplierWrapper.style.display = 'block';
            customerWrapper.style.display = 'none';
        } else {
            supplierWrapper.style.display = 'none';
            customerWrapper.style.display = 'block';
        }
    }

    // Initialize state
    document.addEventListener('DOMContentLoaded', function() {
        toggleParty();
    });

    document.addEventListener('DOMContentLoaded', () => {
        // recalcNetto(); // Don't auto-calc on load to preserve DB values
        toggleParty();
        document.getElementById('direction-select').addEventListener('change', toggleParty);
    });
</script>
@endsection