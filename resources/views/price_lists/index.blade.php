@extends('layouts.app')

@section('title', 'Harga Harian')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Harga Harian</h1>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('home') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">Beranda</a>
                        </li>
                        <li class="text-slate-400 dark:text-slate-600">/</li>
                        <li>
                            <span class="text-sm font-medium text-slate-900 dark:text-white" aria-current="page">Harga Harian</span>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 mb-6">
            <div class="p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-6">
                    <div class="md:col-span-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Tanggal Berlaku</label>
                        <div class="relative">
                            <input type="date" name="date" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm pl-3" value="{{ $date }}">
                        </div>
                    </div>
                    
                    <div class="md:col-span-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Jenis Harga</label>
                        <div class="relative">
                            <select name="type" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm appearance-none">
                                <option value="">Semua</option>
                                <option value="buy" @selected($type==='buy')>Beli</option>
                                <option value="sell" @selected($type==='sell')>Jual</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-4 flex flex-col justify-end">
                        <div class="flex flex-wrap gap-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                                <x-icon name="filter" class="w-4 h-4 mr-2" />
                                <span>Terapkan</span>
                            </button>
                            
                            <a href="{{ route('price-lists.export-pdf', request()->query()) }}" class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" target="_blank" title="Export PDF">
                                <x-icon name="file-type-pdf" class="w-4 h-4" />
                                <span class="hidden sm:inline sm:ml-2">PDF</span>
                            </a>
                            
                            <a href="{{ route('price-lists.export-excel', request()->query()) }}" class="inline-flex items-center px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" target="_blank" title="Export Excel">
                                <x-icon name="file-spreadsheet" class="w-4 h-4" />
                                <span class="hidden sm:inline sm:ml-2">Excel</span>
                            </a>

                            @if(!auth()->user()->hasRole('owner'))
                            <a href="{{ route('price-lists.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                                <x-icon name="plus" class="w-4 h-4 mr-2" />
                                <span class="hidden sm:inline">Tambah</span>
                                <span class="sm:hidden">Add</span>
                            </a>
                            @endif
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
                            <th class="px-4 py-3">Material</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Mata Uang</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($prices as $p)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">
                                    {{ optional($p->material)->name }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($p->price_type === 'buy')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                            Beli
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                                            Jual
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-900 dark:text-white font-medium">
                                    Rp {{ number_format($p->price, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-400">
                                    {{ $p->currency }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-400">
                                    {{ \Carbon\Carbon::parse($p->effective_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if(!auth()->user()->hasRole('owner'))
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('price-lists.edit', $p) }}" class="p-1 text-slate-400 hover:text-amber-500 transition-colors" title="Edit">
                                            <x-icon name="edit" class="w-4 h-4" />
                                        </a>
                                        @if(auth()->user()->hasRole('administrator'))
                                        <form action="{{ route('price-lists.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus harga?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-slate-400 hover:text-red-600 transition-colors" title="Hapus">
                                                <x-icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <x-icon name="search" class="w-8 h-8 mb-2 text-slate-400" />
                                        <p>Tidak ada data harga untuk tanggal ini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($prices->hasPages())
                <div class="px-4 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                    {{ $prices->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
    </div>
@endsection
