@extends('layouts.app')

@section('title', 'Laporan Hutang & Piutang')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 dark:border-slate-700/50 p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-900 to-slate-600 dark:from-white dark:to-slate-300 bg-clip-text text-transparent">
                            Laporan Hutang & Piutang
                        </h1>
                        <p class="mt-2 text-slate-600 dark:text-slate-400">
                            Monitoring lengkap hutang dagang dan piutang usaha
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 dark:bg-white dark:hover:bg-slate-100 text-white dark:text-slate-900 font-medium rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2h6z"/>
                            </svg>
                            <span>Cetak</span>
                        </button>
                        <a href="{{ route('reports.debt-receivable.export-excel', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Excel</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <!-- Total Hutang Card -->
            <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-red-500 to-red-600 p-6 shadow-2xl transition-all duration-300 hover:shadow-3xl hover:-translate-y-1">
                <div class="absolute right-0 top-0 h-32 w-32 translate-x-8 translate-y--8 rounded-full bg-white/10 transition-transform group-hover:scale-110"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 backdrop-blur">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-red-100">Total Hutang</div>
                                <div class="text-xs text-red-200">Kewajiban Pembayaran</div>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-white mb-4">
                        Rp {{ number_format($totalHutang, 0, ',', '.') }}
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div class="bg-white/10 rounded-lg p-3 backdrop-blur">
                            <div class="text-red-200 text-xs">Pembelian</div>
                            <div class="text-white font-semibold">Rp {{ number_format($hutangDetails['pembelian'], 0, ',', '.') }}</div>
                        </div>
                        <div class="bg-white/10 rounded-lg p-3 backdrop-blur">
                            <div class="text-red-200 text-xs">Pinjaman Bank</div>
                            <div class="text-white font-semibold">Rp {{ number_format($hutangDetails['bank_loan'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Piutang Card -->
            <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 p-6 shadow-2xl transition-all duration-300 hover:shadow-3xl hover:-translate-y-1">
                <div class="absolute right-0 top-0 h-32 w-32 translate-x-8 translate-y--8 rounded-full bg-white/10 transition-transform group-hover:scale-110"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 backdrop-blur">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-emerald-100">Total Piutang</div>
                                <div class="text-xs text-emerald-200">Hak Penagihan</div>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-white mb-4">
                        Rp {{ number_format($totalPiutang, 0, ',', '.') }}
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div class="bg-white/10 rounded-lg p-3 backdrop-blur">
                            <div class="text-emerald-200 text-xs">Penjualan</div>
                            <div class="text-white font-semibold">Rp {{ number_format($piutangDetails['penjualan'], 0, ',', '.') }}</div>
                        </div>
                        <div class="bg-white/10 rounded-lg p-3 backdrop-blur">
                            <div class="text-emerald-200 text-xs">Bon Customer</div>
                            <div class="text-white font-semibold">Rp {{ number_format($piutangDetails['customer_credit'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Pinjaman Bank Card -->
            <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 p-6 shadow-2xl transition-all duration-300 hover:shadow-3xl hover:-translate-y-1">
                <div class="absolute right-0 top-0 h-32 w-32 translate-x-8 translate-y--8 rounded-full bg-white/10 transition-transform group-hover:scale-110"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 backdrop-blur">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-blue-100">Total Pinjaman Bank</div>
                                <div class="text-xs text-blue-200">Outstanding Loans</div>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-white mb-4">
                        Rp {{ number_format($hutangDetails['bank_loan'], 0, ',', '.') }}
                    </div>
                    <div class="bg-white/10 rounded-lg p-3 backdrop-blur">
                        <div class="text-blue-200 text-xs mb-1">Jumlah Pinjaman</div>
                        <div class="text-white font-semibold text-sm">
                            {{ $allTransactions->where('type', 'Pinjaman Bank')->count() }} Transaksi
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Bon Customer Card -->
            <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-purple-500 to-purple-600 p-6 shadow-2xl transition-all duration-300 hover:shadow-3xl hover:-translate-y-1">
                <div class="absolute right-0 top-0 h-32 w-32 translate-x-8 translate-y--8 rounded-full bg-white/10 transition-transform group-hover:scale-110"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 backdrop-blur">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-purple-100">Total Bon Customer</div>
                                <div class="text-xs text-purple-200">Customer Credits</div>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-white mb-4">
                        Rp {{ number_format($piutangDetails['customer_credit'], 0, ',', '.') }}
                    </div>
                    <div class="bg-white/10 rounded-lg p-3 backdrop-blur">
                        <div class="text-purple-200 text-xs mb-1">Jumlah Bon</div>
                        <div class="text-white font-semibold text-sm">
                            {{ $allTransactions->where('type', 'Bon Customer')->count() }} Transaksi
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 dark:border-slate-700/50 p-6 mb-8">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-4 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-4 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Customer</label>
                    <select name="customer_id" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-4 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200">
                        <option value="">Semua Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" @selected($customerId == $customer->id)>{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Jenis Transaksi</label>
                    <select name="transaction_type" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-4 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200">
                        <option value="">Semua Jenis</option>
                        <option value="pembelian" @selected(request('transaction_type') == 'pembelian')>🔴 Pembelian</option>
                        <option value="pinjaman_bank" @selected(request('transaction_type') == 'pinjaman_bank')>🔴 Pinjaman Bank</option>
                        <option value="penjualan" @selected(request('transaction_type') == 'penjualan')>🟢 Penjualan</option>
                        <option value="bon_customer" @selected(request('transaction_type') == 'bon_customer')>🟢 Bon Customer</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex items-end gap-2">
                    <button type="submit" class="w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.707 0l-6.414-6.414A1 1 0 014 6.586V4z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Filter
                    </button>
                    <a href="{{ route('reports.debt-receivable') }}" class="w-full px-4 py-2.5 bg-slate-600 hover:bg-slate-700 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582a1 1 0 01.707.707l1.414 1.414A1 1 0 017 12.414V15a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2h5.586a1 1 0 01.707.293l1.414 1.414A1 1 0 0110.414V6z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 dark:border-slate-700/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Nomor</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Tipe</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Partner</th>
                            <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Total</th>
                            <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Dibayar</th>
                            <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Sisa</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Status</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Jatuh Tempo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($allTransactions as $transaction)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                <td class="px-6 py-4 text-sm text-slate-900 dark:text-slate-100">
                                    {{ \Carbon\Carbon::parse($transaction['date'])->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-slate-900 dark:text-slate-100">
                                    {{ $transaction['number'] }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $typeColor = match($transaction['type']) {
                                            'Pembelian' => 'bg-red-100 text-red-700 dark:bg-red-900/20 dark:text-red-400',
                                            'Penjualan' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400',
                                            'Pinjaman Bank' => 'bg-orange-100 text-orange-700 dark:bg-orange-900/20 dark:text-orange-400',
                                            'Bon Customer' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
                                            default => 'bg-slate-100 text-slate-700 dark:bg-slate-900/20 dark:text-slate-400'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $typeColor }}">
                                        {{ $transaction['type'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-900 dark:text-slate-100">
                                    {{ $transaction['partner'] }}
                                </td>
                                <td class="px-6 py-4 text-sm text-right font-mono text-slate-900 dark:text-slate-100">
                                    Rp {{ number_format($transaction['total_amount'], 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-right font-mono text-slate-900 dark:text-slate-100">
                                    Rp {{ number_format($transaction['paid_amount'], 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-right font-bold font-mono">
                                    @php
                                        $remainingColor = $transaction['remaining_amount'] > 0 ? 'text-red-600 dark:text-red-400' : 'text-emerald-600 dark:text-emerald-400';
                                    @endphp
                                    <span class="{{ $remainingColor }}">
                                        Rp {{ number_format($transaction['remaining_amount'], 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusColor = match($transaction['status']) {
                                            'paid' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400',
                                            'draft' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/20 dark:text-amber-400',
                                            'partial' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
                                            'unpaid' => 'bg-red-100 text-red-700 dark:bg-red-900/20 dark:text-red-400',
                                            'settled' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400',
                                            'active' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
                                            default => 'bg-slate-100 text-slate-700 dark:bg-slate-900/20 dark:text-slate-400'
                                        };
                                        $statusText = match($transaction['status']) {
                                            'paid' => 'Lunas',
                                            'draft' => 'Draft',
                                            'partial' => 'Bayar Sebagian',
                                            'unpaid' => 'Belum Lunas',
                                            'settled' => 'Selesai',
                                            'active' => 'Aktif',
                                            default => $transaction['status']
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($transaction['days_overdue'] > 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700 dark:bg-red-900/20 dark:text-red-400">
                                            {{ $transaction['days_overdue'] }} hari
                                        </span>
                                    @else
                                        <span class="text-slate-400 dark:text-slate-500 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-16 h-16 text-slate-300 dark:text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 00-.293.707V16z"/>
                                        </svg>
                                        <p class="text-lg font-medium text-slate-600 dark:text-slate-400">Tidak ada transaksi hutang/piutang</p>
                                        <p class="text-sm text-slate-500 dark:text-slate-500 mt-1">Coba ubah filter atau periode tanggal</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body {
            background: white !important;
        }
        
        .min-h-screen {
            background: white !important;
            min-height: auto !important;
        }
        
        button, a[href*="export"] {
            display: none !important;
        }
        
        .bg-gradient-to-br {
            background: white !important;
        }
        
        .shadow-xl, .shadow-2xl, .shadow-3xl {
            box-shadow: none !important;
        }
        
        .backdrop-blur-xl {
            backdrop-filter: none !important;
        }
        
        .overflow-x-auto {
            overflow: visible !important;
        }
        
        table {
            font-size: 12px;
        }
        
        .text-3xl {
            font-size: 24px !important;
        }
    }
</style>
@endsection
