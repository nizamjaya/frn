@extends('layouts.app')

@section('title', 'Saldo Stok')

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
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Saldo Stok</h1>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('home') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">Beranda</a>
                        </li>
                        <li class="text-slate-400 dark:text-slate-600">/</li>
                        <li>
                            <span class="text-sm font-medium text-slate-900 dark:text-white" aria-current="page">Saldo Stok</span>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 mb-6">
            <div class="p-4 border-b border-slate-200 dark:border-slate-700">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">Filter Saldo Stok</h3>
            </div>
            <div class="p-4">
                <form method="GET" action="{{ route('stock-balances.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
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
                        <div class="md:col-span-6 flex flex-wrap gap-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                                <x-icon name="filter" class="w-4 h-4 mr-2" />
                                Terapkan
                            </button>
                            
                            <a href="{{ route('stock-balances.index', ['recalc' => 1]) }}" class="inline-flex items-center px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" title="Hitung Ulang Stok">
                                <x-icon name="recycle" class="w-4 h-4 mr-2" />
                                Recalc
                            </a>

                            <a href="{{ route('stock-balances.export-excel', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" target="_blank">
                                <x-icon name="file-text" class="w-4 h-4 mr-2" />
                                Excel
                            </a>

                            <a href="{{ route('stock-balances.export-pdf', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" target="_blank">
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
                            <th class="px-4 py-3">Gudang</th>
                            <th class="px-4 py-3">Material</th>
                            <th class="px-4 py-3 text-right">Quantity On Hand (kg)</th>
                            <th class="px-4 py-3 text-right">Average Cost</th>
                            <th class="px-4 py-3 text-right">Total Value</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($balances as $b)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">
                                    {{ optional($b->warehouse)->name }}
                                </td>
                                <td class="px-4 py-3 text-slate-900 dark:text-white">
                                    {{ optional($b->material)->name }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono">
                                    {{ number_format($b->quantity_on_hand, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono">
                                    Rp {{ number_format($b->avg_cost, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold font-mono text-slate-900 dark:text-white">
                                    Rp {{ number_format($b->quantity_on_hand * $b->avg_cost, 2, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-slate-500 dark:text-slate-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <x-icon name="box" class="w-12 h-12 mb-3 text-slate-300 dark:text-slate-600" />
                                        <p class="text-base font-medium">Tidak ada data saldo stok</p>
                                        <p class="text-sm mt-1">Coba ubah filter pencarian Anda</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-50 dark:bg-slate-700/50 border-t border-slate-200 dark:border-slate-700">
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-right font-bold text-slate-900 dark:text-white">
                                Total Nilai Aset (Semua Halaman):
                            </td>
                            <td class="px-4 py-3 text-right font-bold font-mono text-blue-600 dark:text-blue-400">
                                Rp {{ number_format($totalValue, 2, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            @if($balances->hasPages())
                <div class="px-4 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                    {{ $balances->links('pagination::tailwind') }}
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
