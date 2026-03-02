@extends('layouts.app')

@section('title', 'Detail Mutasi Stok')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Detail Mutasi Stok</h1>
            <nav class="flex mt-1" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li>
                        <a href="{{ route('home') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">Beranda</a>
                    </li>
                    <li class="text-slate-400 dark:text-slate-600">/</li>
                    <li>
                        <a href="{{ route('inventory.index') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">Mutasi Stok</a>
                    </li>
                    <li class="text-slate-400 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-sm font-medium text-slate-900 dark:text-white" aria-current="page">Detail</span>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="flex gap-2">
            @auth
                @if(auth()->user()->hasRole('administrator'))
                    <a href="{{ route('inventory.edit', $movement) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm transition-colors">
                        <x-icon name="edit" class="w-4 h-4 mr-2" />
                        Edit
                    </a>
                @endif
            @endauth
            <a href="{{ route('inventory.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-600 dark:hover:bg-slate-700 transition-colors">
                Kembali
            </a>
        </div>
    </div>

    <!-- Details Card -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <h3 class="text-lg font-medium text-slate-900 dark:text-white">Informasi Mutasi</h3>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Tanggal -->
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Tanggal (WITA)</dt>
                    <dd class="text-base text-slate-900 dark:text-white font-medium">
                        {{ \Carbon\Carbon::parse($movement->movement_date)->setTimezone('Asia/Makassar')->format('d/m/Y H:i') }}
                    </dd>
                </div>

                <!-- Gudang -->
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Gudang</dt>
                    <dd class="text-base text-slate-900 dark:text-white">
                        {{ optional($movement->warehouse)->name }}
                    </dd>
                </div>

                <!-- Material -->
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Material</dt>
                    <dd class="text-base text-slate-900 dark:text-white">
                        {{ optional($movement->material)->name }}
                    </dd>
                </div>

                <!-- Jenis -->
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Jenis Mutasi</dt>
                    <dd class="text-base">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $movement->movement_type === 'IN' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : ($movement->movement_type === 'OUT' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400') }}">
                            {{ $movement->movement_type }}
                        </span>
                    </dd>
                </div>

                <!-- Qty -->
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Quantity (kg)</dt>
                    <dd class="text-base text-slate-900 dark:text-white font-mono">
                        {{ number_format($movement->quantity, 2, ',', '.') }}
                    </dd>
                </div>

                <!-- Unit Cost -->
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Unit Cost</dt>
                    <dd class="text-base text-slate-900 dark:text-white font-mono">
                        Rp {{ number_format($movement->unit_cost, 2, ',', '.') }}
                    </dd>
                </div>

                <!-- Amount -->
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Amount</dt>
                    <dd class="text-base text-slate-900 dark:text-white font-mono font-semibold">
                        Rp {{ number_format($movement->amount, 2, ',', '.') }}
                    </dd>
                </div>

                <!-- Referensi -->
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Referensi</dt>
                    <dd class="text-base text-slate-900 dark:text-white">
                        @if($movement->reference_type)
                            @if(stripos($movement->reference_type, 'purchase') !== false)
                                <a href="{{ route('purchases.show', $movement->reference_id) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 hover:underline">
                                    Pembelian #{{ $movement->reference ? $movement->reference->number : $movement->reference_id }}
                                </a>
                            @elseif(stripos($movement->reference_type, 'sale') !== false)
                                <a href="{{ route('sales.show', $movement->reference_id) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 hover:underline">
                                    Penjualan #{{ $movement->reference ? $movement->reference->number : $movement->reference_id }}
                                </a>
                            @else
                                {{ class_basename($movement->reference_type) }} #{{ $movement->reference_id }}
                            @endif
                        @else
                            <span class="text-slate-400 italic">Manual</span>
                        @endif
                    </dd>
                </div>

                <!-- Supplier (Conditional) -->
                @if($movement->reference_type && stripos($movement->reference_type, 'purchase') !== false && $movement->reference)
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Supplier</dt>
                    <dd class="text-base text-slate-900 dark:text-white">
                        <a href="{{ route('suppliers.show', $movement->reference->supplier_id) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 hover:underline">
                            {{ $movement->reference->supplier ? $movement->reference->supplier->name : '-' }}
                        </a>
                    </dd>
                </div>
                @endif

                <!-- Dibuat Oleh -->
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Dibuat Oleh</dt>
                    <dd class="text-base text-slate-900 dark:text-white">
                        @if($movement->user)
                            {{ $movement->user->name }}
                        @elseif($movement->reference)
                            @if(stripos($movement->reference_type, 'purchase') !== false)
                                {{ $movement->reference->creator ? $movement->reference->creator->name : '-' }}
                            @elseif(stripos($movement->reference_type, 'sale') !== false)
                                {{ $movement->reference->user ? $movement->reference->user->name : '-' }}
                            @else
                                -
                            @endif
                        @else
                            -
                        @endif
                    </dd>
                </div>

                <!-- Dibuat Pada -->
                <div>
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Dibuat Pada</dt>
                    <dd class="text-base text-slate-900 dark:text-white">
                        {{ $movement->created_at->setTimezone('Asia/Makassar')->format('d/m/Y H:i') }}
                    </dd>
                </div>

                <!-- Keterangan -->
                @if($movement->notes)
                <div class="col-span-1 md:col-span-2 lg:col-span-3">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Keterangan</dt>
                    <dd class="text-base text-slate-900 dark:text-white bg-slate-50 dark:bg-slate-900/50 p-3 rounded-lg border border-slate-200 dark:border-slate-700">
                        {{ $movement->notes }}
                    </dd>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
