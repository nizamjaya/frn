@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Detail Penjualan</h1>
            <div class="text-sm text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Beranda</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('sales.index') }}" class="hover:text-blue-600 transition-colors">Penjualan</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-800 dark:text-slate-200">#{{ $sale->number }}</span>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('sales.invoice', $sale) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
                <x-icons.printer class="w-4 h-4 mr-2 text-slate-500" />
                Invoice
            </a>
            
            @if(!in_array($sale->status, ['paid']))
            <a href="{{ route('sales.payment.form', $sale) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm shadow-green-500/30">
                <x-icons.cash class="w-4 h-4 mr-2" />
                Pembayaran
            </a>
            @endif

            @if(!in_array($sale->status, ['partial','paid']))
                <a href="{{ route('sales.edit', $sale) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
                    <x-icons.edit class="w-4 h-4 mr-2 text-blue-500" />
                    Edit
                </a>
                
                <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('Hapus penjualan ini?')" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/40 transition-colors shadow-sm">
                        <x-icons.trash class="w-4 h-4 mr-2" />
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <!-- Info Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">No Penjualan</label>
                                <div class="mt-1 text-base font-bold text-slate-800 dark:text-white">{{ $sale->number }}</div>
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
                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Gudang</label>
                                <div class="mt-1 text-base text-slate-800 dark:text-white">{{ optional($sale->warehouse)->name ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</label>
                                <div class="mt-1">
                                    @if($sale->status === 'paid')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                            Lunas
                                        </span>
                                    @elseif($sale->status === 'partial')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                            Dibayar Sebagian
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                            Belum Lunas
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Tagihan</label>
                                <div class="mt-1 text-base font-bold text-slate-800 dark:text-white">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</div>
                            </div>
                            
                            @php
                                $paidAmount = $sale->payments->sum('amount');
                                $deductionsAmount = \App\Models\SalePaymentDeduction::whereHas('salePayment', function($q) use ($sale) {
                                    $q->where('sale_id', $sale->id);
                                })->sum('amount');
                                
                                $totalPaid = $paidAmount + $deductionsAmount;
                                $remaining = max(0, $sale->total_amount - $totalPaid);
                            @endphp

                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Sudah Dibayar</label>
                                <div class="mt-1 text-base font-bold text-green-600 dark:text-green-400">Rp {{ number_format($paidAmount, 0, ',', '.') }}</div>
                            </div>

                            @if($deductionsAmount > 0)
                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Potongan / Retur</label>
                                <div class="mt-1 text-base font-bold text-orange-500">Rp {{ number_format($deductionsAmount, 0, ',', '.') }}</div>
                            </div>
                            @endif

                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Sisa Tagihan</label>
                                <div class="mt-1 text-base font-bold text-red-600 dark:text-red-400">Rp {{ number_format($remaining, 0, ',', '.') }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Keterangan</label>
                                <div class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $sale->notes ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center gap-2 bg-slate-50 dark:bg-slate-800/50">
                <x-icons.cart class="w-5 h-5 text-blue-500" />
                <h3 class="font-semibold text-slate-800 dark:text-white">Item Penjualan</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50 dark:bg-slate-900/50 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-3 font-medium">Material</th>
                            <th class="px-6 py-3 font-medium text-right">Berat (kg)</th>
                            <th class="px-6 py-3 font-medium text-right">Harga/kg</th>
                            <th class="px-6 py-3 font-medium text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach ($sale->items as $it)
                            <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-slate-800 dark:text-white">{{ $it->material->name }}</td>
                                <td class="px-6 py-4 text-right text-slate-600 dark:text-slate-300">{{ number_format($it->quantity_weight, 2, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right text-slate-600 dark:text-slate-300">Rp {{ number_format($it->unit_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right font-medium text-slate-800 dark:text-white">Rp {{ number_format($it->amount, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50 dark:bg-slate-900/50 border-t border-slate-200 dark:border-slate-700">
                        <tr>
                            <td class="px-6 py-4 font-bold text-slate-800 dark:text-white text-right">Total Berat</td>
                            <td class="px-6 py-4 font-bold text-slate-800 dark:text-white text-right">{{ number_format($sale->items->sum('quantity_weight'), 2, ',', '.') }}</td>
                            <td class="px-6 py-4 font-bold text-slate-800 dark:text-white text-right">Total Tagihan</td>
                            <td class="px-6 py-4 font-bold text-blue-600 dark:text-blue-400 text-right">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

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
                            <th class="px-6 py-3 font-medium">Tanggal/Jam</th>
                            <th class="px-6 py-3 font-medium">Metode</th>
                            <th class="px-6 py-3 font-medium">Jumlah</th>
                            <th class="px-6 py-3 font-medium">User</th>
                            <th class="px-6 py-3 font-medium">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach($sale->payments as $sp)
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
                                    {{ optional($sp->user)->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                    {{ $sp->notes ?: '-' }}
                                </td>
                            </tr>
                        @endforeach
                        @if($sale->payments->isEmpty())
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400">
                                    Belum ada riwayat pembayaran.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
