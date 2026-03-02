@extends('layouts.app')

@section('title', 'Detail Pembelian')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Detail Pembelian</h1>
            <div class="text-sm text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Beranda</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('purchases.index') }}" class="hover:text-blue-600 transition-colors">Pembelian</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-800 dark:text-slate-200">#{{ $purchase->number }}</span>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            {{-- Assuming invoice route might exist or will be created, keeping it commented if unsure, but user asked to fix views. 
                 The original file had it commented out. I'll enable standard buttons. --}}
            <!-- 
            <a href="{{ route('purchases.invoice', $purchase) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
                <x-icon name="printer" class="w-4 h-4 mr-2 text-slate-500" />
                Invoice
            </a> 
            -->
            
            @if(!in_array($purchase->status, ['paid']))
            <a href="{{ route('purchases.payment.form', $purchase) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm shadow-green-500/30">
                <x-icon name="cash" class="w-4 h-4 mr-2" />
                Pembayaran
            </a>
            @endif

            @if(!in_array($purchase->status, ['partial','paid']))
                <a href="{{ route('purchases.edit', $purchase) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
                    <x-icon name="edit" class="w-4 h-4 mr-2 text-blue-500" />
                    Edit
                </a>
                
                <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" onsubmit="return confirm('Hapus pembelian ini?')" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/40 transition-colors shadow-sm">
                        <x-icon name="trash" class="w-4 h-4 mr-2" />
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
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">No Pembelian</label>
                                <div class="mt-1 text-base font-bold text-slate-800 dark:text-white">{{ $purchase->number }}</div>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal</label>
                                <div class="mt-1 text-base text-slate-800 dark:text-white">
                                    {{ $purchase->purchase_date->format('d/m/Y') }}
                                    @if($purchase->created_at)
                                        <div class="text-xs text-slate-500 mt-1">
                                            {{ $purchase->created_at->format('H:i') }} WITA
                                            @if($purchase->creator)
                                                <br>Oleh: {{ $purchase->creator->name }}
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Supplier</label>
                                <div class="mt-1 text-base font-medium text-slate-800 dark:text-white">{{ $purchase->supplier->name }}</div>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Gudang</label>
                                <div class="mt-1 text-base text-slate-800 dark:text-white">{{ optional($purchase->warehouse)->name ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</label>
                                <div class="mt-1">
                                    @if($purchase->status === 'paid')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                            Lunas
                                        </span>
                                    @elseif($purchase->status === 'partial')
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
                                <div class="mt-1 text-base font-bold text-slate-800 dark:text-white">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</div>
                            </div>
                            
                            @php
                                // Use passed variables if available, otherwise fallback to 0 or calculation
                                // In the original file, $paid and $remaining were used.
                                // We assume they are passed from controller.
                                $paidAmount = $paid ?? 0;
                                $remainingAmount = $remaining ?? $purchase->total_amount;
                            @endphp

                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Sudah Dibayar</label>
                                <div class="mt-1 text-base font-bold text-green-600 dark:text-green-400">Rp {{ number_format($paidAmount, 0, ',', '.') }}</div>
                            </div>

                            <div>
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Sisa Tagihan</label>
                                <div class="mt-1 text-base font-bold text-red-600 dark:text-red-400">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Keterangan</label>
                                <div class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $purchase->notes ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center gap-2 bg-slate-50 dark:bg-slate-800/50">
                <x-icon name="cart" class="w-5 h-5 text-blue-500" />
                <h3 class="font-semibold text-slate-800 dark:text-white">Item Pembelian</h3>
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
                        @foreach ($purchase->items as $it)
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
                            <td class="px-6 py-4 font-bold text-slate-800 dark:text-white text-right">{{ number_format($purchase->total_weight, 2, ',', '.') }} kg</td>
                            <td class="px-6 py-4 font-bold text-slate-800 dark:text-white text-right">Total Tagihan</td>
                            <td class="px-6 py-4 font-bold text-blue-600 dark:text-blue-400 text-right">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Payment History (If available) -->
        @if(isset($purchase->payments) && $purchase->payments->count() > 0)
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center gap-2 bg-slate-50 dark:bg-slate-800/50">
                <x-icon name="history" class="w-5 h-5 text-purple-500" />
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
                        @foreach($purchase->payments as $pp)
                            <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700/50 transition-colors">
                                <td class="px-6 py-4 text-slate-800 dark:text-slate-200">
                                    {{ \Carbon\Carbon::parse($pp->payment_date)->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                        {{ $pp->method }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-800 dark:text-white">
                                        Rp {{ number_format($pp->amount, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                    {{ optional($pp->user)->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                    {{ $pp->notes ?: '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection