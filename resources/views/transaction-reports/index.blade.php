@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Total Transaksi</h1>
            <div class="mt-1 flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-900 dark:text-slate-200">Total Transaksi</span>
            </div>
        </div>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
            <x-icon name="arrow-left" class="w-4 h-4 mr-2" />
            Kembali ke Dashboard
        </a>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 p-6">
        
        <!-- Section Header -->
        <div class="flex items-center gap-4 mb-8">
            <div class="p-3 bg-orange-100 dark:bg-orange-900/30 rounded-full text-orange-600 dark:text-orange-400">
                <x-icon name="file-text" class="w-8 h-8" />
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Ringkasan Transaksi</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Laporan ringkasan aktivitas penjualan dan pembelian</p>
            </div>
        </div>

        <!-- Filter Form -->
        <form action="{{ route('transaction-reports.index') }}" method="GET" class="mb-8 bg-slate-50 dark:bg-slate-900/50 p-4 rounded-xl border border-slate-100 dark:border-slate-700">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-700 dark:text-slate-300">Pencarian</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="No. Transaksi / Nama..." 
                        class="block w-full rounded-lg border-slate-200 bg-white text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-700 dark:text-slate-300">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}"
                        class="block w-full rounded-lg border-slate-200 bg-white text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-700 dark:text-slate-300">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}"
                        class="block w-full rounded-lg border-slate-200 bg-white text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>
                <div>
                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-sm font-medium transition-colors shadow-md dark:bg-blue-600 dark:hover:bg-blue-700">
                        <x-icon name="filter" class="w-4 h-4 mr-2" />
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>

        <!-- Summary Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Sales Card -->
            <div class="group bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <x-icon name="cart" class="w-24 h-24 text-emerald-600 dark:text-emerald-400 transform rotate-12" />
                </div>
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="p-3 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg text-emerald-600 dark:text-emerald-400">
                            <x-icon name="cart" class="w-6 h-6" />
                        </div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Total Penjualan</h3>
                    </div>
                    <div class="space-y-1">
                        <div class="text-3xl font-bold text-slate-900 dark:text-white">
                            Rp {{ number_format($totalSales, 0, ',', '.') }}
                        </div>
                        <div class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1">
                            <span class="font-medium text-emerald-600 dark:text-emerald-400">{{ number_format($salesCount, 0, ',', '.') }}</span>
                            <span>Transaksi Berhasil</span>
                        </div>
                    </div>
                    
                    <!-- Sales by Status -->
                    <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-sm font-medium text-slate-700 dark:text-slate-300">Detail per Status</h4>
                            <div class="text-xs text-slate-500 dark:text-slate-400">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                            Status termasuk potong bon/DP
                        </span>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-3 text-xs">
                            <!-- Belum Lunas -->
                            <div class="p-4 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-red-600 dark:text-red-400 font-semibold">Belum Lunas</span>
                                    <span class="text-red-700 dark:text-red-300 font-bold text-lg">{{ number_format($salesCountByStatus['belum_lunas'] ?? 0, 0, ',', '.') }} Transaksi</span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-red-600 dark:text-red-400">Total Nominal:</span>
                                        <span class="font-bold text-red-700 dark:text-red-300">Rp {{ number_format($salesByStatus['belum_lunas'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-red-600 dark:text-red-400">Sisa Tagihan:</span>
                                        <span class="font-bold text-red-700 dark:text-red-300">Rp {{ number_format($salesRemainingByStatus['belum_lunas'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Bayar Sebagian -->
                            <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-yellow-600 dark:text-yellow-400 font-semibold">Bayar Sebagian</span>
                                    <span class="text-yellow-700 dark:text-yellow-300 font-bold text-lg">{{ number_format($salesCountByStatus['bayar_sebagian'] ?? 0, 0, ',', '.') }} Transaksi</span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-yellow-600 dark:text-yellow-400">Total Nominal:</span>
                                        <span class="font-bold text-yellow-700 dark:text-yellow-300">Rp {{ number_format($salesByStatus['bayar_sebagian'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-yellow-600 dark:text-yellow-400">Sisa Tagihan:</span>
                                        <span class="font-bold text-yellow-700 dark:text-yellow-300">Rp {{ number_format($salesRemainingByStatus['bayar_sebagian'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Lunas -->
                            <div class="p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg border border-emerald-200 dark:border-emerald-800">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-emerald-600 dark:text-emerald-400 font-semibold">Lunas</span>
                                    <span class="text-emerald-700 dark:text-emerald-300 font-bold text-lg">{{ number_format($salesCountByStatus['lunas'] ?? 0, 0, ',', '.') }} Transaksi</span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-emerald-600 dark:text-emerald-400">Total Nominal:</span>
                                        <span class="font-bold text-emerald-700 dark:text-emerald-300">Rp {{ number_format($salesByStatus['lunas'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Purchases Card -->
            <div class="group bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <x-icon name="box" class="w-24 h-24 text-blue-600 dark:text-blue-400 transform rotate-12" />
                </div>
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg text-blue-600 dark:text-blue-400">
                            <x-icon name="box" class="w-6 h-6" />
                        </div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Total Pembelian</h3>
                    </div>
                    <div class="space-y-1">
                        <div class="text-3xl font-bold text-slate-900 dark:text-white">
                            Rp {{ number_format($totalPurchases, 0, ',', '.') }}
                        </div>
                        <div class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1">
                            <span class="font-medium text-blue-600 dark:text-blue-400">{{ number_format($purchasesCount, 0, ',', '.') }}</span>
                            <span>Transaksi Masuk</span>
                        </div>
                    </div>
                    
                    <!-- Purchases by Status -->
                    <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-sm font-medium text-slate-700 dark:text-slate-300">Detail per Status</h4>
                            <div class="text-xs text-slate-500 dark:text-slate-400">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                            Status termasuk potong bon/DP
                        </span>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-3 text-xs">
                            <!-- Belum Lunas -->
                            <div class="p-4 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-red-600 dark:text-red-400 font-semibold">Belum Lunas</span>
                                    <span class="text-red-700 dark:text-red-300 font-bold text-lg">{{ number_format($purchasesCountByStatus['belum_lunas'] ?? 0, 0, ',', '.') }} Transaksi</span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-red-600 dark:text-red-400">Total Nominal:</span>
                                        <span class="font-bold text-red-700 dark:text-red-300">Rp {{ number_format($purchasesByStatus['belum_lunas'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-red-600 dark:text-red-400">Sisa Tagihan:</span>
                                        <span class="font-bold text-red-700 dark:text-red-300">Rp {{ number_format($purchasesRemainingByStatus['belum_lunas'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Bayar Sebagian -->
                            <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-yellow-600 dark:text-yellow-400 font-semibold">Bayar Sebagian</span>
                                    <span class="text-yellow-700 dark:text-yellow-300 font-bold text-lg">{{ number_format($purchasesCountByStatus['bayar_sebagian'] ?? 0, 0, ',', '.') }} Transaksi</span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-yellow-600 dark:text-yellow-400">Total Nominal:</span>
                                        <span class="font-bold text-yellow-700 dark:text-yellow-300">Rp {{ number_format($purchasesByStatus['bayar_sebagian'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-yellow-600 dark:text-yellow-400">Sisa Tagihan:</span>
                                        <span class="font-bold text-yellow-700 dark:text-yellow-300">Rp {{ number_format($purchasesRemainingByStatus['bayar_sebagian'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Lunas -->
                            <div class="p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg border border-emerald-200 dark:border-emerald-800">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-emerald-600 dark:text-emerald-400 font-semibold">Lunas</span>
                                    <span class="text-emerald-700 dark:text-emerald-300 font-bold text-lg">{{ number_format($purchasesCountByStatus['lunas'] ?? 0, 0, ',', '.') }} Transaksi</span>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-emerald-600 dark:text-emerald-400">Total Nominal:</span>
                                        <span class="font-bold text-emerald-700 dark:text-emerald-300">Rp {{ number_format($purchasesByStatus['lunas'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaksi dengan Potongan Section -->
        @if(count($salesWithDeductions) > 0 || count($purchasesWithDeductions) > 0)
        <div class="mt-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-full text-purple-600 dark:text-purple-400">
                    <x-icon name="file-text" class="w-6 h-6" />
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Transaksi dengan Potongan</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Nota yang sudah lunas dengan potongan bon, DP, atau biaya lainnya</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Sales dengan Potongan -->
                @if(count($salesWithDeductions) > 0)
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                    <h4 class="text-md font-semibold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                        <x-icon name="cart" class="w-5 h-5 text-emerald-600 dark:text-emerald-400" />
                        Penjualan dengan Potongan
                    </h4>
                    <div class="space-y-3">
                        @foreach($salesWithDeductions as $sale)
                        <div class="p-3 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg border border-emerald-200 dark:border-emerald-800">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <span class="font-semibold text-emerald-700 dark:text-emerald-300">{{ $sale['number'] }}</span>
                                    <span class="ml-2 px-2 py-1 bg-emerald-600 text-white text-xs rounded-full">LUNAS</span>
                                </div>
                                <span class="font-bold text-emerald-700 dark:text-emerald-300">Rp {{ number_format($sale['total_amount'], 0, ',', '.') }}</span>
                            </div>
                            <div class="space-y-1 text-xs text-emerald-600 dark:text-emerald-400">
                                <div class="flex justify-between">
                                    <span>Total Tagihan:</span>
                                    <span>Rp {{ number_format($sale['total_amount'], 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Total Dibayar:</span>
                                    <span>Rp {{ number_format($sale['total_paid'], 0, ',', '.') }}</span>
                                </div>
                                @foreach($sale['payments'] as $payment)
                                @if(in_array($payment['method'], ['DP_OFFSET', 'BON', 'POTONG_BON']))
                                <div class="flex justify-between font-semibold">
                                    <span>{{ ucfirst(strtolower(str_replace('_', ' ', $payment['method']))) }}:</span>
                                    <span>Rp {{ number_format($payment['amount'], 0, ',', '.') }}</span>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Purchases dengan Potongan -->
                @if(count($purchasesWithDeductions) > 0)
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                    <h4 class="text-md font-semibold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                        <x-icon name="box" class="w-5 h-5 text-blue-600 dark:text-blue-400" />
                        Pembelian dengan Potongan
                    </h4>
                    <div class="space-y-3">
                        @foreach($purchasesWithDeductions as $purchase)
                        <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <span class="font-semibold text-blue-700 dark:text-blue-300">{{ $purchase['number'] }}</span>
                                    <span class="ml-2 px-2 py-1 bg-blue-600 text-white text-xs rounded-full">LUNAS</span>
                                </div>
                                <span class="font-bold text-blue-700 dark:text-blue-300">Rp {{ number_format($purchase['total_amount'], 0, ',', '.') }}</span>
                            </div>
                            <div class="space-y-1 text-xs text-blue-600 dark:text-blue-400">
                                <div class="flex justify-between">
                                    <span>Total Tagihan:</span>
                                    <span>Rp {{ number_format($purchase['total_amount'], 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Total Dibayar:</span>
                                    <span>Rp {{ number_format($purchase['total_paid'], 0, ',', '.') }}</span>
                                </div>
                                @foreach($purchase['payments'] as $payment)
                                @if(in_array($payment['method'], ['DP_OFFSET', 'BON', 'POTONG_BON']))
                                <div class="flex justify-between font-semibold">
                                    <span>{{ ucfirst(strtolower(str_replace('_', ' ', $payment['method']))) }}:</span>
                                    <span>Rp {{ number_format($payment['amount'], 0, ',', '.') }}</span>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
