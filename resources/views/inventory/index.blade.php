@extends('layouts.app')

@section('title', 'Mutasi Stok')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <style>
        /* Tom Select Dark Mode Support */
        .ts-control {
            border-radius: 0.5rem !important;
            padding: 0.5rem 0.75rem !important;
            border-color: #e2e8f0 !important;
        }
        .dark .ts-control {
            background-color: transparent !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }
        .dark .ts-control input {
            color: #f8fafc !important;
        }
        .dark .ts-dropdown {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            border-color: #334155 !important;
        }
        .dark .ts-dropdown .option {
            color: #f8fafc !important;
        }
        .dark .ts-dropdown .option.active,
        .dark .ts-dropdown .option:hover {
            background-color: #334155 !important;
            color: #f8fafc !important;
        }
        .dark .ts-dropdown .optgroup-header {
            color: #cbd5e1 !important;
            background-color: #1e293b !important;
        }
        /* Remove bootstrap specific overrides that might conflict */
        .ts-wrapper.form-select {
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }
    </style>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Mutasi Stok</h1>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('home') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">Beranda</a>
                        </li>
                        <li class="text-slate-400 dark:text-slate-600">/</li>
                        <li>
                            <span class="text-sm font-medium text-slate-900 dark:text-white" aria-current="page">Mutasi Stok</span>
                        </li>
                    </ol>
                </nav>
            </div>
            @if(!auth()->user()->hasRole('owner'))
            <div>
                <a href="{{ route('inventory.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                    <x-icon name="plus" class="w-4 h-4 mr-2" />
                    Tambah Mutasi
                </a>
            </div>
            @endif
        </div>

        <!-- Filter Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 mb-6">
            <div class="p-4 border-b border-slate-200 dark:border-slate-700">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">Filter Mutasi Stok</h3>
            </div>
            <div class="p-4">
                <form method="GET" action="{{ route('inventory.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Dari</label>
                            <input type="date" name="from" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" value="{{ $from }}">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Sampai</label>
                            <input type="date" name="to" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" value="{{ $to }}">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Jenis</label>
                            <select name="type" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="">Semua</option>
                                <option value="IN" @selected($type==='IN')>IN</option>
                                <option value="OUT" @selected($type==='OUT')>OUT</option>
                                <option value="ADJ" @selected($type==='ADJ')>ADJ</option>
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Gudang</label>
                            <select name="warehouse_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="">Semua</option>
                                @foreach($warehouses as $w)
                                    <option value="{{ $w->id }}" @selected($warehouse_id==$w->id)>{{ $w->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Material</label>
                            <select name="material_id" id="select-material" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="">Semua</option>
                                @foreach($materials as $m)
                                    <option value="{{ $m->id }}" @selected($material_id==$m->id)>{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-12 flex flex-wrap justify-end gap-2 mt-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                                <x-icon name="filter" class="w-4 h-4 mr-2" />
                                Terapkan Filter
                            </button>
                            <a href="{{ route('inventory.export-excel', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" target="_blank">
                                <x-icon name="file-text" class="w-4 h-4 mr-2" />
                                Excel
                            </a>
                            <a href="{{ route('inventory.export-pdf', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" target="_blank">
                                <x-icon name="printer" class="w-4 h-4 mr-2" />
                                PDF
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                    <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs uppercase font-semibold text-slate-500 dark:text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Gudang</th>
                            <th class="px-4 py-3">Material</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3 text-right">Qty (kg)</th>
                            <th class="px-4 py-3 text-right">Unit Cost</th>
                            <th class="px-4 py-3 text-right">Amount</th>
                            <th class="px-4 py-3">Referensi</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($movements as $mv)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                <td class="px-4 py-3 text-slate-900 dark:text-white">
                                    <div class="flex flex-col gap-1">
                                        <span>{{ \Carbon\Carbon::parse($mv->movement_date)->format('d/m/Y') }}</span>
                                        <div class="flex items-center gap-2">
                                            @php
                                                $movementDateTime = \Carbon\Carbon::parse($mv->movement_date);
                                                $timeToShow = ($movementDateTime->format('H:i:s') === '00:00:00') 
                                                    ? \Carbon\Carbon::parse($mv->created_at)->setTimezone('Asia/Makassar')->format('H:i')
                                                    : $movementDateTime->setTimezone('Asia/Makassar')->format('H:i');
                                            @endphp
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400 border border-blue-200 dark:border-blue-500/20">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ $timeToShow }} WITA
                                            </span>
                                            <!-- <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                                </svg>
                                                Denpasar Barat, Bali
                                            </span> -->
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-900 dark:text-white">
                                    {{ optional($mv->warehouse)->name }}
                                </td>
                                <td class="px-4 py-3 text-slate-900 dark:text-white">
                                    {{ optional($mv->material)->name }}
                                </td>
                                <td class="px-4 py-3">
                                    @php
                                        $badgeColor = match($mv->movement_type) {
                                            'IN' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/20',
                                            'OUT' => 'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-400 border-red-200 dark:border-red-500/20',
                                            'ADJ' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border-amber-200 dark:border-amber-500/20',
                                            default => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-600',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium border {{ $badgeColor }}">
                                        {{ $mv->movement_type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-mono">
                                    {{ number_format($mv->quantity, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono">
                                    Rp {{ number_format($mv->unit_cost, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-medium text-slate-900 dark:text-white">
                                    Rp {{ number_format($mv->amount, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-400">
                                    @if($mv->reference_type)
                                        {{ strtoupper($mv->reference_type) }} #{{ $mv->reference_id }}
                                    @else
                                        <span class="text-slate-400 dark:text-slate-500 italic">Manual</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('inventory.show', $mv) }}" class="p-1 text-slate-400 hover:text-blue-600 transition-colors" title="Detail">
                                            <x-icon name="eye" class="w-4 h-4" />
                                        </a>
                                        @if(empty($mv->reference_type))
                                            <a href="{{ route('inventory.edit', $mv) }}" class="p-1 text-slate-400 hover:text-amber-500 transition-colors" title="Edit">
                                                <x-icon name="edit" class="w-4 h-4" />
                                            </a>
                                            @if(auth()->user()->hasRole('administrator'))
                                                <form action="{{ route('inventory.destroy', $mv) }}" method="POST" onsubmit="return confirm('Hapus mutasi ini?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1 text-slate-400 hover:text-red-600 transition-colors" title="Hapus">
                                                        <x-icon name="trash" class="w-4 h-4" />
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-12 text-center text-slate-500 dark:text-slate-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <x-icon name="box" class="w-12 h-12 mb-3 text-slate-300 dark:text-slate-600" />
                                        <p class="text-base font-medium">Tidak ada data mutasi stok</p>
                                        <p class="text-sm mt-1">Coba ubah filter pencarian Anda</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($movements->hasPages())
                <div class="px-4 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                    {{ $movements->links('pagination::tailwind') }}
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if(document.getElementById('select-material')) {
                new TomSelect('#select-material', {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    },
                    plugins: ['dropdown_input'],
                });
            }
        });
    </script>
@endsection
