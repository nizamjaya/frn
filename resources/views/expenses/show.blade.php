@extends('layouts.app')

@section('title', 'Detail Pengeluaran')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                    Detail Pengeluaran
                </h1>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                </svg>
                                <a href="{{ route('expenses.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2 dark:text-gray-400 dark:hover:text-white">Pengeluaran</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                </svg>
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Detail</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Detail Card -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    Informasi Pengeluaran
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Tanggal</div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y H:i') }}
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Dibuat Oleh</div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            @if($expense->user)
                                {{ $expense->user->name }}
                                <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $expense->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') }} WITA
                                </div>
                            @else
                                <span class="text-gray-400 dark:text-gray-500">-</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Akun</div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            @if($expense->account)
                                {{ $expense->account->code }} - {{ $expense->account->name }}
                            @else
                                <span class="text-gray-400 dark:text-gray-500">-</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Jumlah</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            Rp {{ number_format($expense->amount, 2, ',', '.') }}
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Mata Uang</div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ $expense->currency }}
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Keterangan</div>
                    <div class="text-base text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                        {{ $expense->notes ?: '-' }}
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700/30 flex items-center justify-between border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('expenses.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    Kembali
                </a>
                <div class="flex gap-2">
                    <a href="{{ route('cash-books.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                        <x-icon name="file-text" class="w-4 h-4 mr-2" />
                        <span class="hidden sm:inline">Cash Book</span>
                    </a>
                    @if(!auth()->user()->hasRole('owner'))
                    <a href="{{ route('expenses.edit', $expense) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                        <x-icon name="edit" class="w-4 h-4 mr-2" />
                        <span class="hidden sm:inline">Edit</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
