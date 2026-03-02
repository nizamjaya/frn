@extends('layouts.app')

@section('title', 'Tambah Pengeluaran')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                    Tambah Pengeluaran
                </h1>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                </svg>
                                <a href="{{ route('expenses.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2 dark:text-gray-400 dark:hover:text-white">Pengeluaran</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                </svg>
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Tambah</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    Formulir Pengeluaran
                </h2>
            </div>
            <form action="{{ route('expenses.store') }}" method="POST" id="expenseForm" onsubmit="return handleSubmit(event)">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Tanggal -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" name="expense_date" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('expense_date') border-red-500 @enderror" value="{{ old('expense_date', now()->format('Y-m-d\\TH:i')) }}" required>
                    @error('expense_date')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Akun Beban -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Akun Beban <span class="text-red-500">*</span>
                    </label>
                    <select name="account_id" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('account_id') border-red-500 @enderror" required>
                        <option value="">-- Pilih Akun --</option>
                        @foreach($accounts as $a)
                            <option value="{{ $a->id }}" @selected(old('account_id')==$a->id)>{{ $a->code }} - {{ $a->name }}</option>
                        @endforeach
                    </select>
                    @error('account_id')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Akun Pembayaran -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Akun Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select name="payment_account_id" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('payment_account_id') border-red-500 @enderror" required>
                        <option value="">-- Pilih Akun Kas/Bank --</option>
                        @foreach($paymentAccounts as $a)
                            <option value="{{ $a->id }}" @selected(old('payment_account_id')==$a->id)>{{ $a->code }} - {{ $a->name }}</option>
                        @endforeach
                    </select>
                    @error('payment_account_id')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Jumlah -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Jumlah <span class="text-red-500">*</span>
                        </label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <span class="text-gray-500 sm:text-sm">Rp</span>
                            </div>
                            <input type="text" id="amountDisplay" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 pl-10 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('amount') border-red-500 @enderror" placeholder="0" value="{{ old('amount') ? number_format(old('amount'), 0, ',', '.') : '' }}" required>
                            <input type="hidden" name="amount" id="amountInput" value="{{ old('amount') }}">
                        </div>
                        @error('amount')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mata Uang -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Mata Uang
                        </label>
                        <input type="text" name="currency" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('currency') border-red-500 @enderror" value="{{ old('currency','IDR') }}" readonly>
                        @error('currency')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Keterangan
                    </label>
                    <input type="text" name="notes" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('notes') border-red-500 @enderror" value="{{ old('notes') }}">
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('expenses.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 transition ease-in-out duration-150">
                        Kembali
                    </a>
                    <button type="submit" id="btnSubmit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                        <x-icon name="device-floppy" class="w-4 h-4 mr-2" />
                        <span class="hidden sm:inline">Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const amountDisplay = document.getElementById('amountDisplay');
            const amountInput = document.getElementById('amountInput');
            const form = document.getElementById('expenseForm');
            const submitBtn = document.getElementById('btnSubmit');
            let isSubmitting = false;
            let submitCount = 0;
            
            // Currency formatting
            if(amountDisplay) {
                amountDisplay.addEventListener('input', function(e) {
                    let value = this.value.replace(/[^0-9]/g, '');
                    if (value === '') {
                        amountInput.value = '';
                        this.value = '';
                    } else {
                        amountInput.value = value;
                        this.value = new Intl.NumberFormat('id-ID').format(value);
                    }
                });
            }

            // Ultimate double submit prevention
            function handleSubmit(event) {
                // Prevent any submission if already submitting
                if (isSubmitting) {
                    console.log('Submit blocked - already submitting');
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }

                // Prevent multiple rapid submissions
                submitCount++;
                if (submitCount > 1) {
                    console.log('Submit blocked - multiple attempts');
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }

                // Set submitting state immediately
                isSubmitting = true;
                
                // Disable form completely
                form.style.pointerEvents = 'none';
                form.style.opacity = '0.7';
                
                // Disable all form elements
                const allElements = form.querySelectorAll('input, select, button, textarea');
                allElements.forEach(element => {
                    element.disabled = true;
                    element.style.cursor = 'not-allowed';
                });

                // Show loading state
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    submitBtn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Menyimpan...
                    `;
                }

                // Allow form to submit normally
                return true;
            }

            // Additional event listeners for extra protection
            if (form) {
                // Block form submission during submit state
                form.addEventListener('submit', function(e) {
                    if (isSubmitting) {
                        e.preventDefault();
                        e.stopPropagation();
                        return false;
                    }
                });

                // Block button clicks during submit state
                if (submitBtn) {
                    submitBtn.addEventListener('click', function(e) {
                        if (isSubmitting) {
                            e.preventDefault();
                            e.stopPropagation();
                            return false;
                        }
                    });

                    // Block right-click
                    submitBtn.addEventListener('contextmenu', function(e) {
                        if (isSubmitting) {
                            e.preventDefault();
                            return false;
                        }
                    });
                }

                // Block Enter key during submit state
                form.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && isSubmitting) {
                        e.preventDefault();
                        e.stopPropagation();
                        return false;
                    }
                });
            }

            // Reset function for recovery
            window.resetForm = function() {
                isSubmitting = false;
                submitCount = 0;
                if (form) {
                    form.style.pointerEvents = '';
                    form.style.opacity = '';
                    const allElements = form.querySelectorAll('input, select, button, textarea');
                    allElements.forEach(element => {
                        element.disabled = false;
                        element.style.cursor = '';
                    });
                }
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    submitBtn.innerHTML = `
                        <x-icon name="device-floppy" class="w-4 h-4 mr-2" />
                        <span class="hidden sm:inline">Simpan</span>
                    `;
                }
            };

            // Auto-reset after 15 seconds (safety fallback)
            setTimeout(() => {
                if (isSubmitting) {
                    console.log('Auto-reset triggered');
                    window.resetForm();
                }
            }, 15000);
        });
    </script>
@endsection
