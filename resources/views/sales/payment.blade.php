@extends('layouts.app')

@section('title', 'Pembayaran Penjualan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Pembayaran Penjualan</h1>
            <div class="text-sm text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Beranda</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('sales.index') }}" class="hover:text-blue-600 transition-colors">Penjualan</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-800 dark:text-slate-200">Pembayaran #{{ $sale->invoice_number }}</span>
            </div>
        </div>
        <a href="{{ route('sales.show', $sale) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
            <x-icons.arrow-left class="w-4 h-4 mr-2" />
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <!-- Info Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">No Penjualan</label>
                        <div class="mt-1 text-lg font-bold text-slate-800 dark:text-white">{{ $sale->invoice_number }}</div>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal</label>
                        <div class="mt-1 text-base text-slate-800 dark:text-white">
                            {{ $sale->date }}
                            @if($sale->created_at)
                                <div class="text-xs text-slate-500 mt-1">
                                    {{ $sale->created_at->timezone('Asia/Makassar')->format('H:i') }} WITA
                                    @if($sale->user)
                                        <br>Oleh: {{ $sale->user->name }}
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Customer</label>
                        <div class="mt-1 text-base font-medium text-slate-800 dark:text-white">{{ $sale->customer->name }}</div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-slate-100 dark:border-slate-700">
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Tagihan</label>
                        <div class="mt-1 text-xl font-bold text-slate-800 dark:text-white">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</div>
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
                <x-icons.cash class="w-5 h-5 text-blue-500" />
                <h3 class="font-semibold text-slate-800 dark:text-white">Input Pembayaran</h3>
            </div>
            
            <form action="{{ route('sales.payment', $sale) }}" method="POST" id="paymentForm" class="p-6">
                @csrf
                <input type="hidden" name="method" value="CASH_TRANSFER">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Jumlah Pembayaran (Cash/Transfer)
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">Rp</span>
                            <input type="text" class="block w-full rounded-lg border-slate-200 bg-slate-50 pl-10 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('amount') border-red-500 @enderror" id="amountDisplay" value="{{ number_format($remaining, 0, ',', '.') }}">
                            <input type="hidden" name="amount" id="amountInput" value="{{ $remaining }}">
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Maksimal: <span id="maxPaymentLabel" class="font-bold text-slate-700 dark:text-slate-300">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                        </p>
                        @error('amount')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Akun Deposit (Kas/Bank)
                        </label>
                        <select name="deposit_account_id" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('deposit_account_id') border-red-500 @enderror">
                            @foreach($depositAccounts as $acc)
                                <option value="{{ $acc->id }}" {{ (old('deposit_account_id') ?? $defaultAccountId) == $acc->id ? 'selected' : '' }}>
                                    {{ $acc->code }} - {{ $acc->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            <span class="font-semibold text-blue-500">Debit</span> Akun Kas/Bank tempat uang masuk.
                        </p>
                        @error('deposit_account_id')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deductions Section -->
                <div class="mb-6 bg-slate-50 dark:bg-slate-900/50 rounded-lg p-4 border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-medium text-slate-800 dark:text-white flex items-center gap-2">
                            <x-icons.ticket class="w-4 h-4 text-orange-500" />
                            Potongan Pembayaran
                        </h4>
                        @if($creditBalance > 0)
                            <div class="flex items-center gap-2 px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full text-xs font-medium">
                                <x-icons.wallet class="w-3.5 h-3.5" />
                                <span>Saldo Bon: Rp {{ number_format($creditBalance, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>

                    @if($creditBalance > 0)
                        <div id="deductionItems" class="space-y-3 mb-3">
                            {{-- Dynamic Rows Here --}}
                        </div>
                        <button type="button" class="inline-flex items-center px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors" onclick="addDeduction()">
                            <x-icons.plus class="w-3.5 h-3.5 mr-1.5" />
                            Tambah Potongan
                        </button>
                    @else
                        <div class="flex items-center gap-3 text-sm text-slate-500 dark:text-slate-400 p-3 bg-white dark:bg-slate-800 rounded-lg border border-slate-100 dark:border-slate-700">
                            <x-icons.info class="w-5 h-5 text-slate-400" />
                            <p>Customer ini tidak memiliki sisa saldo bon (kredit) yang dapat digunakan sebagai potongan.</p>
                        </div>
                    @endif
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Keterangan
                    </label>
                    <input type="text" name="notes" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 @error('notes') border-red-500 @enderror" value="{{ old('notes') }}" placeholder="Catatan tambahan...">
                    @error('notes')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-slate-700">
                    <button type="submit" id="btnSubmit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                        <x-icons.check class="w-5 h-5" />
                        <span>Simpan Pembayaran</span>
                    </button>
                </div>
            </form>
        </div>
        @else
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl p-6 flex items-start gap-4">
            <div class="p-2 bg-green-100 dark:bg-green-900/50 rounded-full">
                <x-icons.check class="w-6 h-6 text-green-600 dark:text-green-400" />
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
                <x-icons.history class="w-5 h-5 text-purple-500" />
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
                        @forelse($sale->payments as $sp)
                        <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700/50 transition-colors">
                            <td class="px-6 py-4 text-slate-800 dark:text-slate-200">
                                {{ \Carbon\Carbon::parse($sp->payment_date)->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                    {{ $sp->method }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800 dark:text-white">
                                    Rp {{ number_format($sp->amount, 0, ',', '.') }}
                                </div>
                                @if($sp->deductions->count() > 0)
                                    <div class="mt-1 space-y-1">
                                        @foreach($sp->deductions as $deduction)
                                            <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                                <x-icons.minus class="w-3 h-3 text-red-500" />
                                                <span>{{ $deduction->deduction_type }}: Rp {{ number_format($deduction->amount, 0) }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                {{ $sp->notes ?: '-' }}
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
    const totalRemaining = {{ $remaining }};

    function calculateRemaining() {
        let totalDeductions = 0;
        // Select all hidden deduction amount inputs
        document.querySelectorAll('input[name^="deductions"][name$="[amount]"]').forEach(input => {
            let val = parseFloat(input.value) || 0;
            totalDeductions += val;
        });

        // Calculate max cash allowed
        let maxCash = Math.max(0, totalRemaining - totalDeductions);
        
        const amountInput = document.getElementById('amountInput');
        const amountDisplay = document.getElementById('amountDisplay');
        const maxPaymentLabel = document.getElementById('maxPaymentLabel');
        
        if (amountInput && amountDisplay) {
            // Get current user input
            let currentInput = parseFloat(amountInput.value) || 0;
            
            // If current input exceeds max allowed, clamp it
            if (currentInput > maxCash) {
                currentInput = maxCash;
                amountInput.value = currentInput;
                amountDisplay.value = new Intl.NumberFormat('id-ID').format(currentInput);
            }
            
            // Update label
            if (maxPaymentLabel) {
                maxPaymentLabel.textContent = "Rp " + new Intl.NumberFormat('id-ID').format(maxCash);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const amountDisplay = document.getElementById('amountDisplay');
        const amountInput = document.getElementById('amountInput');

        // Initial calculation
        // Set default value to max possible if empty or on load
        let totalDeductions = 0;
        document.querySelectorAll('input[name^="deductions"][name$="[amount]"]').forEach(input => {
            totalDeductions += parseFloat(input.value) || 0;
        });
        let initialMax = Math.max(0, totalRemaining - totalDeductions);
        
        if (amountInput && (!amountInput.value || amountInput.value == totalRemaining)) {
             amountInput.value = initialMax;
             amountDisplay.value = new Intl.NumberFormat('id-ID').format(initialMax);
        }
        
        calculateRemaining();
        
        // Allow manual input but validate against max
        if (amountDisplay && amountInput) {
            amountDisplay.addEventListener('input', function(e) {
                let val = this.value.replace(/\D/g, '');
                
                if (val === '') {
                    amountInput.value = '';
                    return;
                }
                
                let numVal = parseFloat(val);
                
                // Get current deductions to check max limit
                let totalDeductions = 0;
                document.querySelectorAll('input[name^="deductions"][name$="[amount]"]').forEach(input => {
                    totalDeductions += parseFloat(input.value) || 0;
                });
                
                let maxCash = Math.max(0, totalRemaining - totalDeductions);
                
                if (numVal > maxCash) {
                    numVal = maxCash; // Clamp to max
                    val = numVal.toString();
                    // Optional: Show temporary warning
                }
                
                amountInput.value = numVal;
                // Format display value
                this.value = new Intl.NumberFormat('id-ID').format(numVal);
            });
        }

        const form = document.getElementById('paymentForm');
        if (form) {
            form.addEventListener('submit', function() {
                var btn = document.getElementById('btnSubmit');
                btn.disabled = true;
                btn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menyimpan...';
            });
        }
    });
    
    // Deduction Logic - Global Functions
    let deductionIndex = 0;
    const deductionAccounts = @json($deductionAccounts ?? []); 

    function formatDeduction(input, id) {
        let val = input.value.replace(/\D/g, '');
        if (val === '') {
            document.getElementById('deduction_amount_' + id).value = 0;
            calculateRemaining();
            return;
        }
        
        let numVal = parseFloat(val);
        document.getElementById('deduction_amount_' + id).value = numVal;
        input.value = new Intl.NumberFormat('id-ID').format(numVal);
        
        calculateRemaining();
    }

    function addDeduction() {
        const container = document.getElementById('deductionItems');
        const id = deductionIndex++;
        
        let options = '<option value="">-- Pilih Akun --</option>';
        deductionAccounts.forEach(acc => {
            options += `<option value="${acc.id}">[${acc.type}] ${acc.code} - ${acc.name}</option>`;
        });

        const html = `
            <div class="bg-white dark:bg-slate-800 rounded-lg p-3 border border-slate-200 dark:border-slate-700 shadow-sm animate-fade-in-down" id="deduction_${id}">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-3 space-y-1">
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400">Jenis Potongan</label>
                        <select name="deductions[${id}][type]" class="block w-full rounded-lg border-slate-200 bg-slate-50 py-1.5 text-xs focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100" required>
                            <option value="Biaya Bongkar">Biaya Bongkar</option>
                            <option value="Bon Sopir">Bon Sopir</option>
                            <option value="Potong DP/Bon">Potong DP/Bon</option>
                            <option value="Potongan Lain-lain">Potongan Lain-lain</option>
                        </select>
                    </div>
                    <div class="md:col-span-5 space-y-1">
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400">Akun (Expense/Liability)</label>
                        <select name="deductions[${id}][account_id]" class="block w-full rounded-lg border-slate-200 bg-slate-50 py-1.5 text-xs focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100" required>
                            ${options}
                        </select>
                    </div>
                    <div class="md:col-span-3 space-y-1">
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400">Nominal</label>
                        <div class="relative">
                            <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs">Rp</span>
                            <input type="text" class="block w-full rounded-lg border-slate-200 bg-slate-50 pl-8 py-1.5 text-xs focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 deduction-display" oninput="formatDeduction(this, ${id})" placeholder="0" required>
                            <input type="hidden" name="deductions[${id}][amount]" id="deduction_amount_${id}">
                        </div>
                    </div>
                    <div class="md:col-span-1 flex justify-end">
                        <button type="button" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors dark:hover:bg-red-900/30" onclick="removeDeduction(${id})" title="Hapus Potongan">
                            <x-icons.trash class="w-4 h-4" />
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        // Recalculate
        calculateRemaining();
    }

    function removeDeduction(id) {
        const el = document.getElementById('deduction_' + id);
        if (el) {
            el.remove();
            calculateRemaining();
        }
    }
</script>
@endpush
@endsection
