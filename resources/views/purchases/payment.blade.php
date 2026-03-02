@extends('layouts.app')

@section('title', 'Pembayaran Pembelian')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Pembayaran Pembelian</h1>
            <div class="text-sm text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Beranda</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('purchases.index') }}" class="hover:text-blue-600 transition-colors">Pembelian</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-800 dark:text-slate-200">Pembayaran #{{ $purchase->number }}</span>
            </div>
        </div>
        <a href="{{ route('purchases.show', $purchase) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
            <x-icon name="arrow-left" class="w-4 h-4 mr-2" />
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <!-- Info Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">No Pembelian</label>
                        <div class="mt-1 text-lg font-bold text-slate-800 dark:text-white">{{ $purchase->number }}</div>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal</label>
                        <div class="mt-1 text-base text-slate-800 dark:text-white">
                            {{ $purchase->purchase_date->format('d/m/Y') }}
                            @if($purchase->created_at)
                                <div class="text-xs text-slate-500 mt-1">
                                    {{ $purchase->created_at->format('H:i') }}
                                    @if(optional($purchase->creator)->name)
                                        <br>Oleh: {{ $purchase->creator->name }}
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Supplier</label>
                        <div class="mt-1 text-base font-medium text-slate-800 dark:text-white">{{ $purchase->supplier->name }}</div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-slate-100 dark:border-slate-700">
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Tagihan</label>
                        <div class="mt-1 text-xl font-bold text-slate-800 dark:text-white">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</div>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Sudah Dibayar</label>
                        <div class="mt-1 text-xl font-bold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($paid, 0, ',', '.') }}</div>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Sisa Tagihan</label>
                        <div class="mt-1 text-xl font-bold text-red-600 dark:text-red-400">Rp {{ number_format($remaining, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        @if($remaining > 0)
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center gap-2 bg-slate-50 dark:bg-slate-800/50">
                <x-icon name="cash" class="w-5 h-5 text-blue-500" />
                <h3 class="font-semibold text-slate-800 dark:text-white">Input Pembayaran</h3>
            </div>
            
            <form action="{{ route('purchases.payment', $purchase) }}" method="POST" id="paymentForm" class="p-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Metode Pembayaran
                        </label>
                        <select name="method" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('method') border-red-500 @enderror">
                            <option value="MANUAL_PARTIAL">Pembayaran Tunai/Transfer</option>
                            @if($dpBalance > 0)
                                <option value="DP_OFFSET">Potong DP/Bon (Saldo: Rp {{ number_format($dpBalance, 0) }})</option>
                            @endif
                        </select>
                        @error('method')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Jumlah Pembayaran
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">Rp</span>
                            <input type="text" class="block w-full rounded-lg border-slate-200 bg-slate-50 pl-10 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('amount') border-red-500 @enderror" id="amountDisplay" value="{{ old('amount') ? number_format(old('amount'), 0, ',', '.') : number_format($remaining, 0, ',', '.') }}">
                            <input type="hidden" name="amount" id="amountInput" value="{{ old('amount') ?? $remaining }}">
                        </div>
                         <p class="text-xs text-slate-500 dark:text-slate-400">
                            Maksimal: <span class="font-bold text-slate-700 dark:text-slate-300">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                        </p>
                        @error('amount')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Akun Pembayaran (Kas/Bank)
                        </label>
                        <select name="payment_account_id" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('payment_account_id') border-red-500 @enderror">
                            @foreach($paymentAccounts as $acc)
                                <option value="{{ $acc->id }}" {{ (old('payment_account_id') ?? $defaultAccountId) == $acc->id ? 'selected' : '' }}>
                                    {{ $acc->code }} - {{ $acc->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Sumber dana pembayaran | Pilih:1-102/1-101
                        </p>
                        @error('payment_account_id')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                     <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Keterangan
                        </label>
                        <input type="text" name="notes" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('notes') border-red-500 @enderror" value="{{ old('notes') }}" placeholder="Catatan tambahan...">
                        @error('notes')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-slate-700">
                    <button type="submit" id="btnSubmit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                        <x-icon name="check" class="w-5 h-5" />
                        <span>Simpan Pembayaran</span>
                    </button>
                </div>
            </form>
        </div>
        @else
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl p-6 flex items-start gap-4">
            <div class="p-2 bg-green-100 dark:bg-green-900/50 rounded-full">
                <x-icon name="check" class="w-6 h-6 text-green-600 dark:text-green-400" />
            </div>
            <div>
                <h4 class="text-lg font-bold text-green-800 dark:text-green-300">Lunas!</h4>
                <p class="text-green-700 dark:text-green-400 mt-1">Transaksi ini sudah lunas. Tidak diperlukan pembayaran lebih lanjut.</p>
            </div>
        </div>
        @endif

        <!-- Payment History -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center gap-2 bg-slate-50 dark:bg-slate-800/50">
                <x-icon name="history" class="w-5 h-5 text-purple-500" />
                <h3 class="font-semibold text-slate-800 dark:text-white">Riwayat Pembayaran</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50 dark:bg-slate-900/50 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-3 font-medium">Tanggal</th>
                            <th class="px-6 py-3 font-medium">Metode</th>
                            <th class="px-6 py-3 font-medium">Jumlah</th>
                            <th class="px-6 py-3 font-medium">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse($purchase->payments as $pp)
                        <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700/50 transition-colors">
                            <td class="px-6 py-4 text-slate-800 dark:text-slate-200">
                                {{ \Carbon\Carbon::parse($pp->payment_date)->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                    {{ $pp->method }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800 dark:text-white">
                                    Rp {{ number_format($pp->amount, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                {{ $pp->notes ?: '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('paymentForm');
        if (form) {
            form.addEventListener('submit', function() {
                var btn = document.getElementById('btnSubmit');
                if(btn){
                    btn.disabled = true;
                    btn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menyimpan...';
                }
            });
        }

        const amountDisplay = document.getElementById('amountDisplay');
        const amountInput = document.getElementById('amountInput');
        const remainingAmount = {{ $remaining }};

        if (amountDisplay && amountInput) {
            amountDisplay.addEventListener('input', function(e) {
                // Allow digits only
                let value = this.value.replace(/[^0-9]/g, '');
                
                if (value === '') {
                    amountInput.value = '';
                    // this.value = ''; // Don't clear display immediately, allows typing
                    return;
                }
                
                let number = parseInt(value, 10);
                
                // Validate max amount
                if (number > remainingAmount) {
                    number = remainingAmount;
                }

                amountInput.value = number;
                this.value = new Intl.NumberFormat('id-ID').format(number);
            });
            
            // Handle backspace on empty
            amountDisplay.addEventListener('blur', function() {
                 if(this.value === '') {
                     amountInput.value = '';
                 }
            });
        }
    });
</script>
@endpush
@endsection
