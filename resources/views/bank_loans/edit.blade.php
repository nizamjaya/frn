@extends('layouts.app')
@section('title','Edit Pinjaman Bank')
@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                    Edit Pinjaman Bank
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
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Edit</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Formulir Edit Pinjaman Bank</h3>
            </div>
            
            <form action="{{ route('bank-loans.update', $bank_loan) }}" method="POST" id="editForm" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Basic Info -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            No Pinjaman <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="loan_no" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('loan_no') border-red-500 @enderror" value="{{ old('loan_no', $bank_loan->loan_no) }}" required>
                        @error('loan_no')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Bank <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="bank_name" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('bank_name') border-red-500 @enderror" value="{{ old('bank_name', $bank_loan->bank_name) }}" required>
                        @error('bank_name')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Total Pinjaman <span class="text-red-500">*</span>
                        </label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <span class="text-gray-500 sm:text-sm">Rp</span>
                            </div>
                            <input type="text" name="principal_amount_display" id="principal_amount_display" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 pl-10 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('principal_amount') border-red-500 @enderror" value="{{ old('principal_amount_display', number_format($bank_loan->principal_amount, 0, ',', '.')) }}" required>
                            <input type="hidden" name="principal_amount" id="principal_amount" value="{{ old('principal_amount', $bank_loan->principal_amount) }}">
                        </div>
                        @error('principal_amount')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Tanggal Cair <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="disbursement_date" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('disbursement_date') border-red-500 @enderror" value="{{ old('disbursement_date', \Carbon\Carbon::parse($bank_loan->disbursement_date)->format('Y-m-d')) }}" required>
                        @error('disbursement_date')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan</label>
                        <textarea name="notes" rows="2" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('notes') border-red-500 @enderror">{{ old('notes', $bank_loan->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select name="status" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('status') border-red-500 @enderror">
                            <option value="active" @selected(old('status', $bank_loan->status)==='active')>Aktif</option>
                            <option value="closed" @selected(old('status', $bank_loan->status)==='closed')>Closed</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Accounting Settings -->
                <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mb-6">
                    <h4 class="text-base font-medium text-gray-900 dark:text-gray-100 mb-4">Pengaturan Akuntansi</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Akun Kas/Bank (Pencairan/Pembayaran)
                            </label>
                            <select name="cash_account_id" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('cash_account_id') border-red-500 @enderror">
                                <option value="">-- Pilih Akun --</option>
                                @foreach($accounts as $a)
                                    <option value="{{ $a->id }}" @selected(old('cash_account_id', $bank_loan->cash_account_id)==$a->id)>{{ $a->code }} - {{ $a->name }}</option>
                                @endforeach
                            </select>
                            @error('cash_account_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Akun Hutang Bank
                            </label>
                            <select name="loan_account_id" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm @error('loan_account_id') border-red-500 @enderror">
                                <option value="">-- Pilih Akun --</option>
                                @foreach($accounts as $a)
                                    <option value="{{ $a->id }}" @selected(old('loan_account_id', $bank_loan->loan_account_id)==$a->id)>{{ $a->code }} - {{ $a->name }}</option>
                                @endforeach
                            </select>
                            @error('loan_account_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-gray-200 dark:border-gray-700 pt-6">
                    <a href="{{ route('bank-loans.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-300">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm" id="btnSubmit">
                        <x-icon name="device-floppy" class="w-4 h-4 mr-2" />
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editForm');
        const btn = document.getElementById('btnSubmit');

        if (form && btn) {
            form.addEventListener('submit', function() {
                 if (form.checkValidity()) {
                    btn.disabled = true;
                    btn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Menyimpan...';
                }
            });
        }

        const displayInput = document.getElementById('principal_amount_display');
        const hiddenInput = document.getElementById('principal_amount');

        displayInput.addEventListener('input', function(e) {
            // Remove non-digit characters
            let value = this.value.replace(/\D/g, '');
            
            // Update hidden input
            hiddenInput.value = value;
            
            // Format display
            if (value) {
                this.value = new Intl.NumberFormat('id-ID').format(value);
            } else {
                this.value = '';
            }
        });
    });
</script>
@endpush
@endsection
