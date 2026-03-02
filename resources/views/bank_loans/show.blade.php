@extends('layouts.app')

@section('title', 'Detail Pinjaman Bank')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                    Detail Pinjaman Bank
                </h2>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                                Beranda
                            </a>
                        </li>
                        <li class="inline-flex items-center">
                            <x-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                            <a href="{{ route('bank-loans.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white md:ml-2">
                                Pinjaman Bank
                            </a>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <x-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Detail</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="mt-4 md:mt-0 flex space-x-2">
                <a href="{{ route('bank-loans.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                    <x-icon name="arrow-left" class="w-4 h-4 mr-2" />
                    Kembali
                </a>
            </div>
        </div>

        @php
            $totalDisbursed = $bank_loan->transactions->where('type', 'disbursement')->sum('amount');
            $totalRepaid = $bank_loan->transactions->where('type', 'repayment')->sum('amount');
            $outstanding = $totalDisbursed - $totalRepaid;
            
            $statusBadgeClass = '';
            $statusLabel = '';
            
            if ($outstanding <= 0 && $totalDisbursed > 0) {
                $statusBadgeClass = 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300';
                $statusLabel = 'Lunas';
            } elseif ($totalRepaid > 0 && $outstanding > 0) {
                $statusBadgeClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300';
                $statusLabel = 'Bayar Sebagian';
            } else {
                $statusBadgeClass = 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300';
                $statusLabel = 'Belum Lunas';
            }
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left Column: Info & Form -->
            <div class="md:col-span-1 space-y-6">
                <!-- Info Card -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="px-4 py-5 sm:px-6 flex justify-between items-center bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                            Informasi Pinjaman
                        </h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusBadgeClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                    <div class="px-4 py-5 sm:p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">No Pinjaman</label>
                            <div class="mt-1 text-sm font-bold text-gray-900 dark:text-white">{{ $bank_loan->loan_no }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Bank</label>
                            <div class="mt-1 text-sm text-gray-900 dark:text-white">{{ $bank_loan->bank_name }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Plafon / Total Pinjaman</label>
                            <div class="mt-1 text-sm text-gray-900 dark:text-white">Rp {{ number_format($bank_loan->principal_amount, 2, ',', '.') }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Total Cair</label>
                            <div class="mt-1 text-sm font-semibold text-blue-600 dark:text-blue-400">Rp {{ number_format($totalDisbursed, 2, ',', '.') }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Total Dibayar</label>
                            <div class="mt-1 text-sm font-semibold text-green-600 dark:text-green-400">Rp {{ number_format($totalRepaid, 2, ',', '.') }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Sisa Hutang</label>
                            <div class="mt-1 text-sm font-bold text-red-600 dark:text-red-400">Rp {{ number_format($outstanding, 2, ',', '.') }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Rencana Cair</label>
                            <div class="mt-1 text-sm text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($bank_loan->disbursement_date)->format('d/m/Y') }}</div>
                        </div>
                    </div>
                    @if($totalRepaid <= 0)
                        <div class="px-4 py-4 sm:px-6 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('bank-loans.edit', $bank_loan) }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                                <x-icon name="edit" class="w-4 h-4 mr-2" />
                                Edit Informasi
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Add Transaction Card -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="px-4 py-5 sm:px-6 bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                            Tambah Transaksi
                        </h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <form action="{{ route('bank-loans.transactions.store', $bank_loan) }}" method="POST" id="transactionForm">
                            @csrf
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="transaction_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal <span class="text-red-500">*</span></label>
                                    <input type="date" name="transaction_date" id="transaction_date" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm sm:text-sm @error('transaction_date') border-red-500 @enderror" value="{{ now()->format('Y-m-d') }}" required>
                                    @error('transaction_date')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis <span class="text-red-500">*</span></label>
                                    <select name="type" id="type" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm sm:text-sm @error('type') border-red-500 @enderror" required>
                                        <option value="repayment">Pelunasan / Bayar</option>
                                    </select>
                                    @error('type')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="amount_display" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jumlah <span class="text-red-500">*</span></label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                            <span class="text-gray-500 sm:text-sm">Rp</span>
                                        </div>
                                        <input type="text" name="amount_display" id="amount_display" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 pl-10 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm sm:text-sm @error('amount') border-red-500 @enderror" required placeholder="0" data-max="{{ $outstanding }}">
                                        <input type="hidden" name="amount" id="amount">
                                    </div>
                                    @error('amount')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                    <div id="amountError" class="mt-1 text-sm text-red-600 dark:text-red-400 hidden">
                                        Jumlah tidak boleh melebihi sisa hutang: Rp {{ number_format($outstanding, 2, ',', '.') }}
                                    </div>
                                </div>

                                <div>
                                    <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Keterangan</label>
                                    <input type="text" name="notes" id="notes" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm sm:text-sm @error('notes') border-red-500 @enderror">
                                    @error('notes')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-5">
                                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm" id="btnSubmit">
                                    <x-icon name="plus" class="w-4 h-4 mr-2" />
                                    Tambah Transaksi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: History -->
            <div class="md:col-span-2">
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="px-4 py-5 sm:px-6 bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                            Riwayat Transaksi
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jenis</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jumlah</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Keterangan</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($bank_loan->transactions as $t)
                                    @php
                                        $journal = $journalsByTxId[$t->id] ?? null;
                                    @endphp
                                    <tr id="tx-{{ $t->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200">
                                            {{ \Carbon\Carbon::parse($t->transaction_date)->format('d/m/Y') }}
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($t->created_at)->format('H:i') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if($t->type==='disbursement')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                                    Pencairan
                                                </span>
                                            @elseif($t->type==='repayment')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                                    Pelunasan
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                                    {{ $t->type }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200">
                                            Rp {{ number_format($t->amount, 2, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $t->notes }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex justify-end space-x-2">
                                                @if($journal)
                                                    <a href="{{ route('journals.show', $journal) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300" title="Lihat jurnal">
                                                        <x-icon name="file-text" class="w-5 h-5" />
                                                    </a>
                                                @endif
                                                @if(auth()->user()->hasRole('administrator'))
                                                <form action="{{ route('bank-loans.transactions.destroy', [$bank_loan, $t]) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300" title="Hapus">
                                                        <x-icon name="trash" class="w-5 h-5" />
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">
                                            Belum ada transaksi
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Currency formatting
            const displayInput = document.getElementById('amount_display');
            const hiddenInput = document.getElementById('amount');
            const form = document.getElementById('transactionForm');
            const btn = document.getElementById('btnSubmit');

            if (displayInput && hiddenInput) {
                // Get max amount from data attribute
                const maxAmount = parseFloat(displayInput.dataset.max) || 0;
                const amountError = document.getElementById('amountError');
                
                // Initial format if value exists
                if (hiddenInput.value) {
                    displayInput.value = new Intl.NumberFormat('id-ID').format(hiddenInput.value);
                }

                displayInput.addEventListener('input', function(e) {
                    // Remove non-digit characters
                    let value = this.value.replace(/\D/g, '');
                    
                    // Convert to number for validation
                    let numValue = parseFloat(value) || 0;
                    
                    // Validate against max amount
                    if (numValue > maxAmount) {
                        // Show error message
                        if (amountError) {
                            amountError.classList.remove('hidden');
                        }
                        // Add red border to input
                        this.classList.add('border-red-500');
                        this.classList.remove('border-gray-300', 'dark:border-gray-600');
                    } else {
                        // Hide error message
                        if (amountError) {
                            amountError.classList.add('hidden');
                        }
                        // Remove red border
                        this.classList.remove('border-red-500');
                        this.classList.add('border-gray-300', 'dark:border-gray-600');
                    }
                    
                    // Update hidden input
                    hiddenInput.value = value;
                    
                    // Format display
                    if (value) {
                        this.value = new Intl.NumberFormat('id-ID').format(value);
                    } else {
                        this.value = '';
                    }
                });
            }

            if (form && btn) {
                form.addEventListener('submit', function(e) {
                    // Get current amount value
                    const displayInput = document.getElementById('amount_display');
                    const hiddenInput = document.getElementById('amount');
                    const maxAmount = parseFloat(displayInput.dataset.max) || 0;
                    const currentAmount = parseFloat(hiddenInput.value) || 0;
                    
                    // Prevent submission if amount exceeds outstanding
                    if (currentAmount > maxAmount) {
                        e.preventDefault();
                        
                        // Show error message
                        const amountError = document.getElementById('amountError');
                        if (amountError) {
                            amountError.classList.remove('hidden');
                        }
                        
                        // Add red border
                        displayInput.classList.add('border-red-500');
                        displayInput.classList.remove('border-gray-300', 'dark:border-gray-600');
                        
                        // Scroll to error
                        amountError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        
                        return false;
                    }
                    
                    btn.disabled = true;
                    // Add loading state style
                    btn.classList.add('opacity-75', 'cursor-not-allowed');
                    btn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Menyimpan...
                    `;
                });
            }
        });
    </script>
@endsection