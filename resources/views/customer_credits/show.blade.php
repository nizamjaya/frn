@extends('layouts.app')

@section('title', 'Detail Kredit Customer')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                Detail Kredit Customer #{{ $customer_credit->id }}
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
                            <a href="{{ route('customer-credits.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2 dark:text-gray-400 dark:hover:text-white">Bon Customer</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Detail</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('customer-credits.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                <x-icon name="arrow-left" class="w-4 h-4 mr-2" />
                <span class="hidden sm:inline">Kembali</span>
            </a>
            @if(!$customer_credit->applications()->exists())
            <a href="{{ route('customer-credits.edit', $customer_credit) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                <x-icon name="edit" class="w-4 h-4 mr-2" />
                <span class="hidden sm:inline">Edit</span>
            </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Informasi Kredit -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 h-fit">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Informasi Kredit</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Customer</div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ $customer_credit->customer->name }}
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Tanggal Kredit</div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ $customer_credit->credit_date->format('d/m/Y') }}
                            <div class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                {{ \Carbon\Carbon::parse($customer_credit->created_at)->timezone('Asia/Makassar')->format('H:i') }} WITA
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Tipe</div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ ucfirst($customer_credit->type) }}
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Jumlah Awal</div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            Rp {{ number_format($customer_credit->amount, 0, ',', '.') }}
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Diinput Oleh</div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ optional($customer_credit->user)->name ?? 'System' }}
                            <div class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                {{ $customer_credit->created_at->format('d/m/Y H:i') }} WITA
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Status</div>
                        <div class="mt-1">
                            @if($customer_credit->is_applied)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                                    <span class="w-2 h-2 mr-1.5 bg-green-400 rounded-full"></span>
                                    Terpakai Habis
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">
                                    <span class="w-2 h-2 mr-1.5 bg-blue-400 rounded-full"></span>
                                    Tersedia
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Keterangan</div>
                        <div class="text-base text-gray-900 dark:text-gray-100">
                            {{ $customer_credit->notes ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Penggunaan -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Riwayat Penggunaan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Tanggal</th>
                            <th scope="col" class="px-6 py-3">No Penjualan</th>
                            <th scope="col" class="px-6 py-3">Jumlah Dipakai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer_credit->applications as $app)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                <td class="px-6 py-4">
                                    {{ $app->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                    @if($app->sale)
                                        <a href="{{ route('sales.show', $app->sale) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 hover:underline">
                                            {{ $app->sale->sale_number ?? 'SALE-' . str_pad($app->sale->id, 6, '0', STR_PAD_LEFT) }}
                                        </a>
                                    @elseif($app->invoice)
                                        <a href="{{ route('invoices.show', $app->invoice) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 hover:underline">
                                            {{ $app->invoice->invoice_number }}
                                        </a>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-500">Manual</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                    Rp {{ number_format($app->amount_applied, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                    Belum ada penggunaan kredit ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($customer_credit->applications->count() > 0)
                    <tfoot class="bg-gray-50 dark:bg-gray-700 font-semibold text-gray-900 dark:text-white">
                        <tr>
                            <td colspan="2" class="px-6 py-3 text-right">Total Terpakai</td>
                            <td class="px-6 py-3">Rp {{ number_format($customer_credit->applications->sum('amount_applied'), 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="px-6 py-3 text-right">Sisa</td>
                            <td class="px-6 py-3 text-blue-600 dark:text-blue-400">Rp {{ number_format($customer_credit->amount - $customer_credit->applications->sum('amount_applied'), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
