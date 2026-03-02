@extends('layouts.app')

@section('title', 'Produk/Barang')

@push('styles')
<style>
    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(2px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 50;
    }
    .dark .loading-overlay {
        background: rgba(30, 41, 59, 0.8);
    }
</style>
@endpush

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Produk/Barang</h1>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('home') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">Beranda</a>
                        </li>
                        <li class="text-slate-400 dark:text-slate-600">/</li>
                        <li>
                            <span class="text-sm font-medium text-slate-900 dark:text-white" aria-current="page">Produk/Barang</span>
                        </li>
                    </ol>
                </nav>
            </div>
            @can('create_materials')
            <div>
                <a href="{{ route('materials.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                    <x-icon name="plus" class="w-4 h-4 mr-2" />
                    Tambah Produk
                </a>
            </div>
            @endcan
        </div>

        <!-- Filter Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 mb-6">
            <div class="p-4 border-b border-slate-200 dark:border-slate-700">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">Filter Produk</h3>
            </div>
            <div class="p-4">
                <form id="filterForm" action="{{ route('materials.index') }}" method="GET">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Pencarian</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <x-icon name="search" class="h-4 w-4 text-slate-400" />
                                </div>
                                <input type="text" id="searchInput" name="search" class="block w-full pl-10 rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="Cari kode atau nama..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Kategori</label>
                            <select id="categoryFilter" name="category_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Status</label>
                            <select id="statusFilter" name="active" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="">Semua Status</option>
                                <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="md:col-span-4 flex flex-wrap gap-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                                <x-icon name="filter" class="w-4 h-4 mr-2" />
                                Filter
                            </button>
                            <a href="{{ route('materials.index') }}" id="resetBtn" class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-medium rounded-lg transition-colors shadow-sm dark:bg-slate-800 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700">
                                <x-icon name="rotate" class="w-4 h-4 mr-2" />
                                Reset
                            </a>
                            <div class="flex gap-2 ml-auto">
                                <a href="{{ route('materials.export-excel', request()->query()) }}" class="inline-flex items-center px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" target="_blank" title="Export Excel">
                                    <x-icon name="file-spreadsheet" class="w-4 h-4" />
                                </a>
                                <a href="{{ route('materials.export-pdf', request()->query()) }}" class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" target="_blank" title="Export PDF">
                                    <x-icon name="file-type-pdf" class="w-4 h-4" />
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden relative">
            <div id="loadingOverlay" class="loading-overlay hidden">
                <div class="flex flex-col items-center">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <span class="mt-2 text-sm text-slate-600 dark:text-slate-400">Memuat...</span>
                </div>
            </div>
            
            <div id="tableContainer" class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                    <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs uppercase font-semibold text-slate-500 dark:text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Unit</th>
                            <th class="px-4 py-3 text-center">Aktif</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="materialsTableBody" class="divide-y divide-slate-200 dark:divide-slate-700">
                        @foreach ($materials as $m)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">
                                    {{ $m->code }}
                                </td>
                                <td class="px-4 py-3 text-slate-900 dark:text-white">
                                    {{ $m->name }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ optional($m->category)->name }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $m->unit }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($m->active)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                            Ya
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                            Tidak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('edit_materials')
                                        <a href="{{ route('materials.edit', $m) }}" class="p-1 text-slate-400 hover:text-amber-500 transition-colors" title="Edit">
                                            <x-icon name="edit" class="w-4 h-4" />
                                        </a>
                                        @endcan
                                        @can('delete_materials')
                                        <form action="{{ route('materials.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-slate-400 hover:text-red-600 transition-colors" title="Hapus">
                                                <x-icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div id="paginationContainer">
                @if($materials->hasPages())
                    <div class="px-4 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                        {{ $materials->links('vendor.pagination.tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const statusFilter = document.getElementById('statusFilter');
    const resetBtn = document.getElementById('resetBtn');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const tableContainer = document.getElementById('tableContainer');
    const paginationContainer = document.getElementById('paginationContainer');
    
    let searchTimeout;
    
    // Real-time search function
    function performSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const formData = new FormData(document.getElementById('filterForm'));
            const params = new URLSearchParams(formData);
            
            // Show loading
            loadingOverlay.classList.remove('hidden');
            
            // Fetch filtered data
            fetch(`{{ route('materials.index') }}?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            })
            .then(response => response.text())
            .then(html => {
                // Update table container with partial view
                tableContainer.innerHTML = html;
                
                // Update URL without page reload
                const newUrl = `${window.location.pathname}?${params.toString()}`;
                window.history.pushState({}, '', newUrl);
                
                // Hide loading
                loadingOverlay.classList.add('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                loadingOverlay.classList.add('hidden');
            });
        }, 300); // 300ms delay for typing
    }
    
    // Event listeners for real-time filtering
    searchInput.addEventListener('input', performSearch);
    categoryFilter.addEventListener('change', performSearch);
    statusFilter.addEventListener('change', performSearch);
    
    // Reset button functionality
    resetBtn.addEventListener('click', function(e) {
        e.preventDefault();
        searchInput.value = '';
        categoryFilter.value = '';
        statusFilter.value = '';
        performSearch();
    });
    
    // Handle browser back/forward
    window.addEventListener('popstate', function() {
        location.reload();
    });
});
</script>
@endpush
