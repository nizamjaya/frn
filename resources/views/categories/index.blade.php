@extends('layouts.app')

@section('title', 'Kategori Barang')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Kategori Barang</h1>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('home') }}" class="text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300">Beranda</a>
                        </li>
                        <li class="text-slate-400 dark:text-slate-600">/</li>
                        <li>
                            <span class="text-sm font-medium text-slate-900 dark:text-white" aria-current="page">Kategori Barang</span>
                        </li>
                    </ol>
                </nav>
            </div>
            
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('categories.export-pdf') }}" class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" target="_blank" title="Export PDF">
                    <x-icon name="file-type-pdf" class="w-4 h-4 mr-2" />
                    <span class="hidden sm:inline">Export PDF</span>
                </a>
                <a href="{{ route('categories.export-excel') }}" class="inline-flex items-center px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm" target="_blank" title="Export Excel">
                    <x-icon name="file-spreadsheet" class="w-4 h-4 mr-2" />
                    <span class="hidden sm:inline">Export Excel</span>
                </a>
                @can('create_categories')
                <a href="{{ route('categories.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                    <x-icon name="plus" class="w-4 h-4 mr-2" />
                    <span class="hidden sm:inline">Tambah Kategori</span>
                    <span class="sm:hidden">Tambah</span>
                </a>
                @endcan
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                    <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs uppercase font-semibold text-slate-500 dark:text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Deskripsi</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">
                                    {{ $category->name }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-400">
                                    {{ $category->description }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('edit_categories')
                                        <a href="{{ route('categories.edit', $category) }}" class="p-1 text-slate-400 hover:text-amber-500 transition-colors" title="Edit">
                                            <x-icon name="edit" class="w-4 h-4" />
                                        </a>
                                        @endcan
                                        @can('delete_categories')
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')" class="inline">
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
            
            @if($categories->hasPages())
                <div class="px-4 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                    {{ $categories->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
    </div>
@endsection
