@extends('layouts.app')
@section('title','Tambah Akun')
@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                    Tambah Akun
                </h2>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <x-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                                <a href="{{ route('accounts.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Akun</a>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <x-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Tambah</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-white">
                    Formulir Akun
                </h3>
            </div>
            <form action="{{ route('accounts.store') }}" method="POST" class="p-4 sm:p-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kode <span class="text-red-500">*</span></label>
                        <div class="flex gap-2">
                            <input type="text" id="code-input" name="code" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('code') border-red-500 @enderror" value="{{ old('code', $suggestedCode) }}" required>
                        </div>
                        @error('code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        <button type="button" id="regen-code-btn" class="mt-2 inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 shadow-sm text-xs font-medium rounded text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            <x-icon name="rotate" class="w-3 h-3 mr-1" />
                            Generate ulang
                        </button>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama <span class="text-red-500">*</span></label>
                        <input type="text" name="name" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('name') border-red-500 @enderror" value="{{ old('name') }}" required>
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis <span class="text-red-500">*</span></label>
                        <select id="type-select" name="type" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('type') border-red-500 @enderror" required>
                            @foreach($types as $t)
                                <option value="{{ $t }}" @selected(old('type')===$t)>{{ ucfirst($t) }}</option>
                            @endforeach
                        </select>
                        @error('type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Parent</label>
                        <select name="parent_id" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('parent_id') border-red-500 @enderror">
                            <option value="">-- Tanpa Parent --</option>
                            @foreach($parents as $p)
                                <option value="{{ $p->id }}" @selected(old('parent_id')==$p->id)>{{ $p->code }} - {{ $p->name }}</option>
                            @endforeach
                        </select>
                        @error('parent_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" name="is_active" value="1" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" @checked(old('is_active', true))>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end space-x-3">
                    <a href="{{ route('accounts.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                        <x-icon name="device-floppy" class="w-4 h-4 mr-2" />
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function makeCode(type, ymd) {
            const t = String(type || '').slice(0, 3).toUpperCase();
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            let rand = '';
            for (let i = 0; i < 5; i++) {
                rand += chars[Math.floor(Math.random() * chars.length)];
            }
            return `COA-${t}-${ymd}-${rand}`;
        }

        document.addEventListener('DOMContentLoaded', () => {
            const ymd = "{{ now()->format('ymd') }}";
            const typeSelect = document.getElementById('type-select');
            const codeInput = document.getElementById('code-input');
            const regenBtn = document.getElementById('regen-code-btn');
            let lastGenerated = codeInput?.value || '';
            let isManual = false;

            if (codeInput && !codeInput.value) {
                codeInput.value = makeCode(typeSelect?.value, ymd);
                lastGenerated = codeInput.value;
            }

            codeInput?.addEventListener('input', () => {
                isManual = true;
            });

            typeSelect?.addEventListener('change', () => {
                if (!codeInput) return;
                if (!codeInput.value || !isManual || codeInput.value === lastGenerated) {
                    codeInput.value = makeCode(typeSelect.value, ymd);
                    lastGenerated = codeInput.value;
                    isManual = false;
                }
            });

            regenBtn?.addEventListener('click', () => {
                if (!codeInput) return;
                codeInput.value = makeCode(typeSelect?.value, ymd);
                lastGenerated = codeInput.value;
                isManual = false;
            });
        });
    </script>
@endsection