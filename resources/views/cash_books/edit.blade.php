@extends('layouts.app')

@section('title', 'Edit Cash Book')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                    Edit Cash Book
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
                                <a href="{{ route('cash-books.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Cash Book</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                </svg>
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Edit</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="mb-6 border-b border-gray-200 dark:border-gray-700 pb-4">
                    <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Formulir Edit Cash Book</h3>
                </div>
                
                <form action="{{ route('cash-books.update', $cash_book) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- Row 1 -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Tanggal <span class="text-red-500">*</span>
                            </label>
                            <input type="datetime-local" name="transaction_date" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('transaction_date') border-red-500 @enderror" value="{{ old('transaction_date', \Carbon\Carbon::parse($cash_book->transaction_date)->format('Y-m-d\\TH:i')) }}" required>
                            @error('transaction_date')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select name="category" id="categorySelect" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('category') border-red-500 @enderror" required>
                                <option value="cash_in" @selected(old('category', $cash_book->category)==='cash_in')>Cash In (Masuk)</option>
                                <option value="cash_out" @selected(old('category', $cash_book->category)==='cash_out')>Cash Out (Keluar)</option>
                                <option value="administrative" @selected(old('category', $cash_book->category)==='administrative')>Administratif</option>
                            </select>
                            @error('category')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Akun Kas/Bank <span class="text-red-500">*</span>
                            </label>
                            <select name="cash_account_id" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('cash_account_id') border-red-500 @enderror" required>
                                <option value="">-- Pilih Akun --</option>
                                @foreach($cashAccounts as $a)
                                    <option value="{{ $a->id }}" @selected(old('cash_account_id', $cash_book->cash_account_id)==$a->id)>{{ $a->code }} - {{ $a->name }}</option>
                                @endforeach
                            </select>
                            @error('cash_account_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Row 2 -->
                        <div class="md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Akun Lawan (Contra)
                            </label>
                            <select name="account_id" id="accountSelect" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('account_id') border-red-500 @enderror">
                                <option value="">-- Pilih Akun --</option>
                                @foreach($accounts as $a)
                                    <option value="{{ $a->id }}" data-code="{{ $a->code }}" @selected(old('account_id', $cash_book->account_id)==$a->id)>{{ $a->code }} - {{ $a->name }}</option>
                                @endforeach
                            </select>
                            @error('account_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Jumlah <span class="text-red-500">*</span>
                            </label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <span class="text-gray-500 sm:text-sm">Rp</span>
                                </div>
                                <input type="number" step="0.01" name="amount" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 pl-10 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('amount') border-red-500 @enderror" value="{{ old('amount', $cash_book->amount) }}" required>
                            </div>
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Keterangan
                            </label>
                            <textarea name="notes" rows="1" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('notes') border-red-500 @enderror">{{ old('notes', $cash_book->notes) }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('cash-books.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 transition ease-in-out duration-150">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                            <x-icon name="device-floppy" class="w-4 h-4 mr-2" />
                            <span class="hidden sm:inline">Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categorySelect = document.getElementById('categorySelect');
            const accountSelect = document.getElementById('accountSelect');
            
            // Function to update account based on category
            function updateAccount() {
                const category = categorySelect.value;
                let targetCode = '';
                
                if (category === 'cash_in') {
                    // Default Penjualan: 4-101
                    targetCode = '4-101';
                } else if (category === 'cash_out') {
                    // Default Pembelian: 5-101
                    targetCode = '5-101';
                }
                
                if (targetCode) {
                    // Find option with data-code matching targetCode
                    for (let i = 0; i < accountSelect.options.length; i++) {
                        const option = accountSelect.options[i];
                        if (option.getAttribute('data-code') === targetCode) {
                            accountSelect.value = option.value;
                            // Trigger change event
                            accountSelect.dispatchEvent(new Event('change'));
                            break;
                        }
                    }
                }
            }

            // Listen for changes
            categorySelect.addEventListener('change', updateAccount);
            
            // Do NOT run on load for edit, as we want to preserve the existing value
        });
    </script>
@endsection
