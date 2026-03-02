@extends('layouts.app')
@section('title','Penjualan')
@section('content')
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                    Daftar Penjualan
                </h2>
                <ol class="mt-1 flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                    <li>
                        <a href="{{ route('home') }}" class="hover:text-slate-700 dark:hover:text-slate-300 transition-colors">Beranda</a>
                    </li>
                    <li class="text-slate-400 dark:text-slate-600">/</li>
                    <li class="font-medium text-slate-900 dark:text-slate-100">Penjualan</li>
                </ol>
                @isset($nowBali)
                    <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Waktu Bali (WITA): {{ $nowBali->format('d/m/Y H:i') }}
                    </div>
                @endisset
            </div>
            
            @can('create_sales')
            <div>
                <a href="{{ route('sales.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-colors">
                    <x-icons.plus class="h-4 w-4" />
                    <span class="hidden sm:inline">Buat Penjualan Baru</span>
                    <span class="sm:hidden">Baru</span>
                </a>
            </div>
            @endcan
        </div>

        <!-- Filters -->
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
            <form method="GET" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5 items-end">
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-700 dark:text-slate-300">Pencarian</label>
                    <input type="text" name="search" 
                           class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500"
                           placeholder="No Penjualan / Customer" 
                           value="{{ request('search') }}">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-700 dark:text-slate-300">Dari Tanggal</label>
                    <input type="date" name="start_date" 
                           class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                           value="{{ request('start_date') }}">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-700 dark:text-slate-300">Sampai Tanggal</label>
                    <input type="date" name="end_date" 
                           class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                           value="{{ request('end_date') }}">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-700 dark:text-slate-300">Status</label>
                    <select name="status" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        <option value="">Semua</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Sebagian</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-slate-200 transition-colors">
                        <x-icons.filter class="h-4 w-4" />
                        <span>Filter</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                    <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Total Tagihan</th>
                            <th class="px-4 py-3">Terbayar</th>
                            <th class="px-4 py-3">Sisa Tagihan</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700 bg-white dark:bg-slate-900">
                        @forelse ($sales as $s)
                            @php
                                $paidAmount = $s->payments->sum('amount');
                                $deductionsAmount = $s->payments->pluck('deductions')->flatten()->sum('amount');
                                $totalPaid = $paidAmount + $deductionsAmount;
                                $remaining = max(0, $s->total_amount - $totalPaid);
                                
                                $statusLabel = match($s->status) {
                                    'paid' => 'Lunas',
                                    'partial' => 'Bayar Sebagian',
                                    default => 'Belum Lunas'
                                };
                                
                                $statusClass = match($s->status) {
                                    'paid' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300',
                                    'partial' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
                                    default => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300'
                                };
                            @endphp
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-900 dark:text-slate-100">
                                    <a href="{{ route('sales.show', $s) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                        {{ $s->number }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <div>{{ $s->sale_date->format('d/m/Y') }}</div>
                                    @if($s->created_at)
                                        <div class="mt-0.5 text-xs text-slate-500">
                                            {{ $s->created_at->timezone('Asia/Makassar')->format('H:i') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-900 dark:text-slate-100">{{ $s->customer->name }}</div>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900 dark:text-slate-100">
                                    Rp {{ number_format($s->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-emerald-600 dark:text-emerald-400">
                                    Rp {{ number_format($totalPaid, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-red-600 dark:text-red-400">
                                    Rp {{ number_format($remaining, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($s->status !== 'paid')
                                            <a href="{{ route('sales.payment.form', $s) }}" class="inline-flex items-center justify-center rounded-lg bg-emerald-600 p-1.5 text-white hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 transition-colors" title="Bayar">
                                                <x-icons.cash class="h-4 w-4" />
                                            </a>
                                        @endif
                                        
                                        @can('print_sales')
                                            <a href="{{ route('sales.invoice', ['sale' => $s, 'export_pdf' => 1]) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 transition-colors" target="_blank" title="PDF">
                                                <x-icons.file-text class="h-4 w-4" />
                                            </a>
                                            <a href="{{ route('sales.invoice', $s) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 transition-colors" target="_blank" title="Print">
                                                <x-icons.printer class="h-4 w-4" />
                                            </a>
                                        @endcan
                                        
                                        @can('view_sales')
                                            <a href="{{ route('sales.show', $s) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 transition-colors" title="Detail">
                                                <x-icons.eye class="h-4 w-4" />
                                            </a>
                                        @endcan

                                        @can('edit_sales')
                                            @if(auth()->user()->hasRole('administrator') || !in_array($s->status, ['paid', 'partial']))
                                            <a href="{{ route('sales.edit', $s) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 transition-colors" title="Edit">
                                                <x-icons.edit class="h-4 w-4" />
                                            </a>
                                            @endif
                                        @endcan
                                        
                                        @can('delete_sales')
                                            @if(auth()->user()->hasRole('administrator') || !in_array($s->status, ['paid', 'partial']))
                                            <form action="{{ route('sales.destroy', $s) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white p-1.5 text-red-600 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-200 focus:ring-offset-2 dark:border-red-900/30 dark:bg-slate-800 dark:text-red-400 dark:hover:bg-red-900/20 transition-colors" title="Hapus">
                                                    <x-icons.trash class="h-4 w-4" />
                                                </button>
                                            </form>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <x-icons.box class="h-8 w-8 text-slate-300 dark:text-slate-600" />
                                        <p>Belum ada data penjualan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
             <!-- Pagination -->
             @if($sales->hasPages())
            <div class="bg-white dark:bg-gray-800 px-4 py-3 border-t border-gray-200 dark:border-gray-700 sm:px-6">
                {{ $sales->links('vendor.pagination.tailwind') }}
            </div>
            @endif
        </div>
    </div>
@endsection