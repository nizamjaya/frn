@extends('layouts.app')

@section('title', 'Edit Mutasi Stok')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Edit Mutasi Stok</h1>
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
                        <span class="text-sm font-medium text-slate-900 dark:text-white" aria-current="page">Edit</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
        <div class="p-6">
            <form action="{{ route('inventory.update', $movement) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                            Tanggal <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" name="movement_date" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('movement_date') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" value="{{ old('movement_date', \Carbon\Carbon::parse($movement->movement_date)->format('Y-m-d\\TH:i')) }}" required>
                        @error('movement_date')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                            Jenis Mutasi <span class="text-red-500">*</span>
                        </label>
                        <select name="movement_type" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('movement_type') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" required>
                            <option value="IN" @selected(old('movement_type', $movement->movement_type)==='IN')>IN (Masuk)</option>
                            <option value="OUT" @selected(old('movement_type', $movement->movement_type)==='OUT')>OUT (Keluar)</option>
                            <option value="ADJ" @selected(old('movement_type', $movement->movement_type)==='ADJ')>ADJ (Penyesuaian)</option>
                        </select>
                        @error('movement_type')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                            Gudang <span class="text-red-500">*</span>
                        </label>
                        <select name="warehouse_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('warehouse_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" required>
                            <option value="">-- Pilih Gudang --</option>
                            @foreach($warehouses as $w)
                                <option value="{{ $w->id }}" @selected(old('warehouse_id', $movement->warehouse_id)==$w->id)>{{ $w->name }}</option>
                            @endforeach
                        </select>
                        @error('warehouse_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                            Material <span class="text-red-500">*</span>
                        </label>
                        <select name="material_id" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('material_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" required>
                            <option value="">-- Pilih Material --</option>
                            @foreach($materials as $m)
                                <option value="{{ $m->id }}" @selected(old('material_id', $movement->material_id)==$m->id)>{{ $m->name }}</option>
                            @endforeach
                        </select>
                        @error('material_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                            Quantity (kg) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" step="0.001" name="quantity" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('quantity') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" value="{{ old('quantity', abs($movement->quantity)) }}" required>
                        @error('quantity')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                            Unit Cost (Rp)
                        </label>
                        <input type="number" step="0.01" min="0" name="unit_cost" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('unit_cost') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" value="{{ old('unit_cost', $movement->unit_cost) }}">
                        @error('unit_cost')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                        Keterangan
                    </label>
                    <textarea name="notes" rows="3" class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('notes') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">{{ old('notes', $movement->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <a href="{{ route('inventory.index') }}" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-600 dark:hover:bg-slate-700">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm transition-colors">
                        <x-icon name="device-floppy" class="w-4 h-4 mr-2" />
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
