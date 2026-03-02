@extends('layouts.app')
@section('title','Jurnal')
@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                    Jurnal Umum
                </h2>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                                Beranda
                            </a>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <x-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Jurnal</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="mt-4 md:mt-0 flex space-x-2">
                @if(!auth()->user()->hasRole('owner'))
                <a href="{{ route('journals.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                    <x-icon name="plus" class="w-4 h-4 mr-2" />
                    Tambah Jurnal
                </a>
                @endif
            </div>
        </div>

        <!-- Filter -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-4 sm:p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dari</label>
                        <input type="date" name="from" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ $from }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sampai</label>
                        <input type="date" name="to" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ $to }}">
                    </div>
                    <div class="flex items-end">
                        <button class="w-full inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                            <x-icon name="filter" class="w-4 h-4 mr-2" />
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Nomor</th>
                            <th scope="col" class="px-6 py-3">Tanggal</th>
                            <th scope="col" class="px-6 py-3">Deskripsi</th>
                            <th scope="col" class="px-6 py-3">Debit</th>
                            <th scope="col" class="px-6 py-3">Kredit</th>
                            <th scope="col" class="px-6 py-3">Sumber</th>
                            <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($entries as $e)
                            @php
                                $d = $e->lines->sum('debit');
                                $c = $e->lines->sum('credit');
                            @endphp
                            <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                    {{ $e->number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($e->entry_date)->format('d/m/Y') }}</div>
                                    @if($e->created_at)
                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-300">
                                                {{ \Carbon\Carbon::parse($e->created_at)->timezone('Asia/Makassar')->format('H:i') }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white">
                                    {{ $e->description }}
                                </td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white">
                                    Rp {{ number_format($d,2) }}
                                </td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white">
                                    Rp {{ number_format($c,2) }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($e->source_type)
                                        @php
                                            $label = strtoupper($e->source_type) . ' #' . $e->source_id;
                                            $url = null;
                                            if ($e->source_type === 'purchase') {
                                                $url = route('purchases.show', $e->source_id);
                                            } elseif ($e->source_type === 'weigh_ticket') {
                                                $url = route('weigh-tickets.show', $e->source_id);
                                            } elseif ($e->source_type === 'sale') {
                                                $url = route('sales.show', $e->source_id);
                                            } elseif ($e->source_type === 'bank_loan') {
                                                $url = route('bank-loans.show', $e->source_id);
                                            } elseif ($e->source_type === 'expense') {
                                                $url = route('expenses.show', $e->source_id);
                                            } elseif ($e->source_type === 'cash_book') {
                                                $url = route('cash-books.edit', $e->source_id);
                                            } elseif ($e->source_type === 'bank_loan_tx') {
                                                $tx = \App\Models\BankLoanTransaction::find($e->source_id);
                                                if ($tx) {
                                                    $url = route('bank-loans.show', $tx->bank_loan_id) . '#tx-' . $tx->id;
                                                }
                                            }
                                        @endphp
                                        @if($url)
                                            <a href="{{ $url }}" class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300 hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors">
                                                <x-icon name="link" class="w-3 h-3 mr-1" /> {{ $label }}
                                            </a>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                                {{ $label }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-gray-500 dark:text-gray-400">Manual</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('journals.show', $e) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 transition-colors" title="Detail">
                                            <x-icon name="eye" class="w-5 h-5" />
                                        </a>
                                        @if(empty($e->source_type))
                                            <a href="{{ route('journals.edit', $e) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors" title="Edit">
                                                <x-icon name="edit" class="w-5 h-5" />
                                            </a>
                                            <form action="{{ route('journals.destroy', $e) }}" method="POST" onsubmit="return confirm('Hapus jurnal?')" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors" title="Hapus">
                                                    <x-icon name="trash" class="w-5 h-5" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @if($entries->isEmpty())
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <x-icon name="database-off" class="w-12 h-12 mb-3 text-gray-300 dark:text-gray-600" />
                                        <p>Tidak ada data jurnal.</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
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