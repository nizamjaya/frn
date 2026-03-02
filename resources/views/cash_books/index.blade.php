@extends('layouts.app')

@section('title', 'Cash Book')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                    Cash Book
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
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Cash Book</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 mb-6">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dari</label>
                        <input type="date" name="from" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" value="{{ $from }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sampai</label>
                        <input type="date" name="to" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" value="{{ $to }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                        <select name="category" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                            <option value="">Semua</option>
                            <option value="cash_in" @selected($cat==='cash_in')>CASH IN (Masuk)</option>
                            <option value="cash_out" @selected($cat==='cash_out')>CASH OUT (Keluar)</option>
                            <option value="sales_deduction" @selected($cat==='sales_deduction')>CASH OUT (Potongan)</option>
                            <option value="administrative" @selected($cat==='administrative')>ADMINISTRATIF</option>
                            <option value="saving" @selected($cat==='saving')>TABUNGAN (MASUK)</option>
                            <option value="saving_withdrawal" @selected($cat==='saving_withdrawal')>TABUNGAN (KELUAR)</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2 flex-wrap">
                        <button class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                            <x-icon name="search" class="w-4 h-4 mr-2" />
                            <span class="hidden sm:inline">Terapkan</span>
                        </button>
                        
                        <a href="{{ route('cash-books.export-pdf', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm" target="_blank">
                            <x-icon name="file-type-pdf" class="w-4 h-4 mr-2" />
                            <span class="hidden sm:inline">PDF</span>
                        </a>
                        
                        <a href="{{ route('cash-books.export-excel', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm" target="_blank">
                            <x-icon name="file-spreadsheet" class="w-4 h-4 mr-2" />
                            <span class="hidden sm:inline">Excel</span>
                        </a>

                        @can('create_cash_book')
                        <a href="{{ route('cash-books.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                            <x-icon name="plus" class="w-4 h-4 mr-2" />
                            <span class="hidden sm:inline">Tambah</span>
                        </a>
                        @endcan
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Cards -->
        <!-- Cash Summary -->
        <div class="mb-8">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4 flex items-center gap-2">
                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                Ringkasan Kas
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Cash In -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 dark:bg-green-900 p-3 rounded-full">
                            <x-icon name="arrow-down-right" class="w-6 h-6 text-green-600 dark:text-green-400" />
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total CASH IN</div>
                            <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">Rp {{ number_format($totalCashIn, 2, ',', '.') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Cash Out -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-red-100 dark:bg-red-900 p-3 rounded-full">
                            <x-icon name="arrow-up-right" class="w-6 h-6 text-red-600 dark:text-red-400" />
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total CASH OUT</div>
                            <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">Rp {{ number_format($totalCashOut, 2, ',', '.') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Sisa Kas -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 dark:bg-blue-900 p-3 rounded-full">
                            <x-icon name="wallet" class="w-6 h-6 text-blue-600 dark:text-blue-400" />
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Sisa Kas (Ops)</div>
                            <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">Rp {{ number_format($total, 2, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Non-Cash Summary -->
        <div class="mb-8">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4 flex items-center gap-2">
                <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                Ringkasan Non-Kas
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Administrative -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 dark:bg-yellow-900 p-3 rounded-full">
                            <x-icon name="info-circle" class="w-6 h-6 text-yellow-600 dark:text-yellow-400" />
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total ADMINISTRATIF</div>
                            <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">Rp {{ number_format($totalAdministrative, 2, ',', '.') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Saving -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 dark:bg-purple-900 p-3 rounded-full">
                            <x-icon name="piggy-bank" class="w-6 h-6 text-purple-600 dark:text-purple-400" />
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total TABUNGAN</div>
                            <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">Rp {{ number_format($totalSaving, 2, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Tanggal</th>
                            <th scope="col" class="px-6 py-3">Kategori</th>
                            <th scope="col" class="px-6 py-3">Akun</th>
                            <th scope="col" class="px-6 py-3">Jumlah</th>
                            <th scope="col" class="px-6 py-3">Mata Uang</th>
                            <th scope="col" class="px-6 py-3">Sumber</th>
                            <th scope="col" class="px-6 py-3">Keterangan</th>
                            <th scope="col" class="px-6 py-3">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entries as $e)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900 dark:text-white">
                                        {{ \Carbon\Carbon::parse($e->transaction_date)->format('d/m/Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 flex items-center">
                                        <x-icon name="clock" class="w-3 h-3 mr-1" />
                                        {{ \Carbon\Carbon::parse($e->transaction_date)->format('H:i') }} WITA
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($e->category==='cash_in')
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">CASH IN</span>
                                    @elseif($e->category==='cash_out')
                                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">CASH OUT</span>
                                    @elseif($e->category==='sales_deduction')
                                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">CASH OUT</span>
                                        <div class="text-xs text-gray-500 mt-1">(Potongan)</div>
                                    @elseif($e->category==='administrative')
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-yellow-900 dark:text-yellow-300">ADMINISTRATIF</span>
                                    @elseif($e->category==='saving')
                                        <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-purple-900 dark:text-purple-300">TABUNGAN (MASUK)</span>
                                    @elseif($e->category==='saving_withdrawal')
                                        <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-orange-900 dark:text-orange-300">TABUNGAN (KELUAR)</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-gray-700 dark:text-gray-300">{{ $e->category }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($e->account)
                                        {{ $e->account->code }} - {{ $e->account->name }}
                                    @else
                                        {{ $e->account_id ?? '-' }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                    Rp {{ number_format($e->amount, 2, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $e->currency }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($e->source_type)
                                        @php
                                            $label = strtoupper(str_replace('_', ' ', $e->source_type)) . ' #' . $e->source_id;
                                            $url = null;
                                            if ($e->source_type === 'purchase') {
                                                $url = route('purchases.show', $e->source_id);
                                            } elseif ($e->source_type === 'weigh_ticket') {
                                                $url = route('weigh-tickets.show', $e->source_id);
                                            } elseif ($e->source_type === 'sale') {
                                                $url = route('sales.show', $e->source_id);
                                            } elseif ($e->source_type === 'sale_payment') {
                                                $payment = \App\Models\SalePayment::find($e->source_id);
                                                if ($payment && $payment->sale) {
                                                    $url = route('sales.show', $payment->sale_id);
                                                    $label = 'PENJUALAN ' . $payment->sale->number;
                                                }
                                            } elseif ($e->source_type === 'bank_loan') {
                                                $url = route('bank-loans.show', $e->source_id);
                                            } elseif ($e->source_type === 'bank_loan_tx') {
                                                $tx = \App\Models\BankLoanTransaction::find($e->source_id);
                                                if ($tx && $tx->bank_loan) {
                                                    $url = route('bank-loans.show', $tx->bank_loan_id);
                                                    $label = 'BANK LOAN #' . $tx->bank_loan->loan_no;
                                                }
                                            } elseif ($e->source_type === 'customer_credit') {
                                                $url = route('customer-credits.index', ['type' => 'bon']); 
                                            } elseif ($e->source_type === 'expense') {
                                                $url = route('expenses.show', $e->source_id); 
                                            }
                                        @endphp
                                        @if($url)
                                            <a href="{{ $url }}" class="inline-flex items-center px-3 py-1 border border-blue-600 text-blue-600 rounded-md text-xs font-medium hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:border-blue-400 dark:text-blue-400 dark:hover:bg-blue-900 transition ease-in-out duration-150">
                                                <x-icon name="link" class="w-3 h-3 mr-1" />
                                                {{ $label }}
                                            </a>
                                        @else
                                            <span class="text-gray-500 dark:text-gray-400 text-xs">{{ $label }}</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400 dark:text-gray-500 text-xs italic">Manual</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-500 dark:text-gray-400 text-sm">
                                    {{ $e->notes }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if(empty($e->source_type))
                                        <div class="flex items-center justify-end space-x-2">
                                            @can('edit_cash_book')
                                            <a href="{{ route('cash-books.edit', $e) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                                <x-icon name="pencil" class="w-5 h-5" />
                                            </a>
                                            @endcan
                                            @can('delete_cash_book')
                                            <form action="{{ route('cash-books.destroy', $e) }}" method="POST" onsubmit="return confirm('Hapus entry?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 bg-transparent border-0 p-0 cursor-pointer">
                                                    <x-icon name="trash" class="w-5 h-5" />
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($entries->hasPages())
            <div class="bg-white dark:bg-gray-800 px-4 py-3 border-t border-gray-200 dark:border-gray-700 sm:px-6">
                {{ $entries->links('vendor.pagination.tailwind') }}
            </div>
            @endif
        </div>
    </div>
@endsection
