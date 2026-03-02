@extends('layouts.app')
@section('title','Detail Jurnal')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                Detail Jurnal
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
                            <a href="{{ route('journals.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Jurnal</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <x-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Detail</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-2">
            <a href="{{ route('journals.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                <x-icon name="arrow-left" class="w-4 h-4 mr-2" />
                Kembali
            </a>
            @if(empty($journal->source_type))
                <a href="{{ route('journals.edit', $journal) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                    <x-icon name="edit" class="w-4 h-4 mr-2" />
                    Edit
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <!-- Info Card -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-4 sm:p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Nomor</div>
                        <div class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ $journal->number }}</div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal</div>
                        <div class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($journal->entry_date)->format('d/m/Y') }}</div>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Sumber</div>
                        <div class="mt-1">
                            @if($journal->source_type)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                    {{ strtoupper($journal->source_type) }} #{{ $journal->source_id }}
                                </span>
                            @else
                                <span class="text-gray-500 dark:text-gray-400">Manual</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Deskripsi</div>
                    <div class="mt-1 text-gray-900 dark:text-white">{{ $journal->description ?: '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Lines Table -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3">Akun</th>
                            <th class="px-6 py-3">Memo</th>
                            <th class="px-6 py-3 text-right">Debit</th>
                            <th class="px-6 py-3 text-right">Kredit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @php
                            $sumDebit = 0;
                            $sumCredit = 0;
                        @endphp
                        @foreach($journal->lines as $ln)
                            @php
                                $sumDebit += (float)$ln->debit;
                                $sumCredit += (float)$ln->credit;
                            @endphp
                            <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                    @if($ln->account)
                                        {{ $ln->account->code }} - {{ $ln->account->name }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-500 dark:text-gray-400">
                                    {{ $ln->memo }}
                                </td>
                                <td class="px-6 py-4 text-right font-medium text-gray-900 dark:text-white">
                                    Rp {{ number_format($ln->debit, 2, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right font-medium text-gray-900 dark:text-white">
                                    Rp {{ number_format($ln->credit, 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                        <tr class="bg-gray-50 dark:bg-gray-700 font-bold">
                            <td colspan="2" class="px-6 py-4 text-right text-gray-900 dark:text-white">Total</td>
                            <td class="px-6 py-4 text-right text-gray-900 dark:text-white">Rp {{ number_format($sumDebit, 2, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right text-gray-900 dark:text-white">Rp {{ number_format($sumCredit, 2, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection