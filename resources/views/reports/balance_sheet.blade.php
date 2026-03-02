@extends('layouts.app')

@section('title', 'Neraca Keuangan')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between mb-6 print:hidden">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    Neraca Keuangan (Balance Sheet)
                </h2>
                <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
                    <div class="mt-2 flex items-center text-sm text-slate-500 dark:text-slate-400">
                        <nav class="flex" aria-label="Breadcrumb">
                            <ol role="list" class="flex items-center space-x-2">
                                <li>
                                    <a href="{{ route('home') }}" class="text-slate-400 hover:text-slate-500 dark:hover:text-slate-300">
                                        <x-icons.home class="h-5 w-5 flex-shrink-0" aria-hidden="true" />
                                        <span class="sr-only">Home</span>
                                    </a>
                                </li>
                                <li>
                                    <svg class="h-5 w-5 flex-shrink-0 text-slate-300 dark:text-slate-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                                    </svg>
                                </li>
                                <li>
                                    <span class="text-sm font-medium text-slate-500 dark:text-slate-400" aria-current="page">Neraca Keuangan</span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <button type="button" onclick="window.print()" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-700 dark:hover:bg-slate-700">
                    <x-icons.printer class="-ml-0.5 mr-1.5 h-5 w-5 text-slate-400" aria-hidden="true" />
                    Cetak
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white dark:bg-slate-800 shadow rounded-lg mb-6 print:hidden">
            <div class="px-4 py-5 sm:p-6">
                <form method="GET" class="flex flex-col sm:flex-row gap-4 items-end">
                    <div class="w-full sm:w-auto">
                        <label for="as_of" class="block text-sm font-medium leading-6 text-slate-900 dark:text-slate-200">Per Tanggal</label>
                        <div class="mt-2">
                            <input type="date" name="as_of" id="as_of" value="{{ $asOf }}" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6 dark:bg-slate-900 dark:text-white dark:ring-slate-700 dark:focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="w-full sm:w-auto">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                            <x-icons.filter class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Report Content -->
        <div class="bg-white dark:bg-slate-800 shadow rounded-lg overflow-hidden">
            <div class="px-4 py-5 sm:p-6">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white uppercase tracking-wide">Neraca Keuangan</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Per Tanggal: {{ \Carbon\Carbon::parse($asOf)->format('d/m/Y') }}</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 relative">
                    <!-- Vertical Divider for Desktop -->
                    <div class="hidden lg:block absolute left-1/2 top-0 bottom-0 w-px bg-slate-200 dark:bg-slate-700 -ml-px"></div>

                    <!-- Assets Column -->
                    <div class="flex flex-col">
                        <div class="mb-4 pb-2 border-b-2 border-blue-500 dark:border-blue-400">
                            <h3 class="text-lg font-bold text-blue-600 dark:text-blue-400 uppercase tracking-wide">ASET (AKTIVA)</h3>
                        </div>
                        
                        <div class="flex-grow overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                    @forelse($data['asset'] as $row)
                                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                            <td class="whitespace-nowrap py-3 pl-0 pr-3 text-sm font-medium text-slate-500 dark:text-slate-400 w-[20%]">{{ $row['code'] }}</td>
                                            <td class="whitespace-nowrap py-3 px-3 text-sm text-slate-700 dark:text-slate-300">{{ $row['name'] }}</td>
                                            <td class="whitespace-nowrap py-3 pl-3 pr-0 text-sm text-right font-medium text-slate-900 dark:text-white">Rp {{ number_format($row['amount'], 2, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center py-6 text-sm text-slate-500 dark:text-slate-400 italic">Tidak ada data aset</td></tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr class="border-t-2 border-slate-300 dark:border-slate-600 bg-slate-50/50 dark:bg-slate-800/50">
                                        <td colspan="2" class="py-4 pl-0 pr-3 text-base font-bold text-slate-900 dark:text-white uppercase">Total Aset</td>
                                        <td class="py-4 pl-3 pr-0 text-base font-bold text-right text-blue-600 dark:text-blue-400">Rp {{ number_format($totals['asset'], 2, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Liabilities & Equity Column -->
                    <div class="flex flex-col">
                        <div class="mb-4 pb-2 border-b-2 border-red-500 dark:border-red-400">
                            <h3 class="text-lg font-bold text-red-600 dark:text-red-400 uppercase tracking-wide">KEWAJIBAN & MODAL (PASIVA)</h3>
                        </div>

                        <div class="flex-grow">
                            <!-- Liabilities -->
                            <div class="mb-8">
                                <h4 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3 flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    Kewajiban (Liabilitas)
                                </h4>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700 mb-2">
                                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                            @forelse($data['liability'] ?? [] as $row)
                                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                                    <td class="whitespace-nowrap py-3 pl-0 pr-3 text-sm font-medium text-slate-500 dark:text-slate-400 w-[20%]">{{ $row['code'] }}</td>
                                                    <td class="whitespace-nowrap py-3 px-3 text-sm text-slate-700 dark:text-slate-300">{{ $row['name'] }}</td>
                                                    <td class="whitespace-nowrap py-3 pl-3 pr-0 text-sm text-right font-medium text-slate-900 dark:text-white">Rp {{ number_format($row['amount'], 2, ',', '.') }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="3" class="text-center py-4 text-sm text-slate-500 dark:text-slate-400 italic">Tidak ada data kewajiban</td></tr>
                                            @endforelse
                                        </tbody>
                                        <tfoot>
                                            <tr class="border-t border-slate-200 dark:border-slate-700">
                                                <td colspan="2" class="py-3 pl-0 pr-3 text-sm font-bold text-slate-600 dark:text-slate-300">Total Kewajiban</td>
                                                <td class="py-3 pl-3 pr-0 text-sm font-bold text-right text-slate-700 dark:text-slate-200">Rp {{ number_format($totals['liability'], 2, ',', '.') }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <!-- Equity -->
                            <div class="mb-4">
                                <h4 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    Modal (Ekuitas)
                                </h4>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700 mb-2">
                                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                            @forelse($data['equity'] ?? [] as $row)
                                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                                    <td class="whitespace-nowrap py-3 pl-0 pr-3 text-sm font-medium text-slate-500 dark:text-slate-400 w-[20%]">{{ $row['code'] }}</td>
                                                    <td class="whitespace-nowrap py-3 px-3 text-sm text-slate-700 dark:text-slate-300">{{ $row['name'] }}</td>
                                                    <td class="whitespace-nowrap py-3 pl-3 pr-0 text-sm text-right font-medium text-slate-900 dark:text-white">Rp {{ number_format($row['amount'], 2, ',', '.') }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="3" class="text-center py-4 text-sm text-slate-500 dark:text-slate-400 italic">Tidak ada data modal</td></tr>
                                            @endforelse
                                        </tbody>
                                        <tfoot>
                                            <tr class="border-t border-slate-200 dark:border-slate-700">
                                                <td colspan="2" class="py-3 pl-0 pr-3 text-sm font-bold text-slate-600 dark:text-slate-300">Total Modal</td>
                                                <td class="py-3 pl-3 pr-0 text-sm font-bold text-right text-slate-700 dark:text-slate-200">Rp {{ number_format($totals['equity'], 2, ',', '.') }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <!-- Total Pasiva -->
                            <div class="mt-auto border-t-2 border-slate-300 dark:border-slate-600 pt-4 bg-slate-50/50 dark:bg-slate-800/50">
                                <div class="flex justify-between items-center">
                                    <span class="text-base font-bold text-slate-900 dark:text-white uppercase">Total Pasiva</span>
                                    <span class="text-base font-bold text-red-600 dark:text-red-400">Rp {{ number_format($totals['liability'] + $totals['equity'], 2, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Balance Check -->
                @php
                    $isBalanced = abs($totals['asset'] - ($totals['liability'] + $totals['equity'])) < 1;
                @endphp
                <div class="mt-8 rounded-lg p-4 border {{ $isBalanced ? 'bg-emerald-50 border-emerald-200 dark:bg-emerald-900/20 dark:border-emerald-800' : 'bg-rose-50 border-rose-200 dark:bg-rose-900/20 dark:border-rose-800' }}">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="flex items-center gap-3">
                            <div class="flex-shrink-0">
                                @if($isBalanced)
                                    <div class="h-10 w-10 rounded-full bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                                        <x-icons.check class="h-6 w-6" />
                                    </div>
                                @else
                                    <div class="h-10 w-10 rounded-full bg-rose-100 dark:bg-rose-900/50 flex items-center justify-center text-rose-600 dark:text-rose-400">
                                        <x-icons.alert class="h-6 w-6" />
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h3 class="text-lg font-bold uppercase {{ $isBalanced ? 'text-emerald-800 dark:text-emerald-400' : 'text-rose-800 dark:text-rose-400' }}">
                                    {{ $isBalanced ? 'Neraca Seimbang (Balance)' : 'Neraca Tidak Seimbang (Unbalanced)' }}
                                </h3>
                                @if(!$isBalanced)
                                    <p class="text-sm text-rose-600 dark:text-rose-300 mt-1">
                                        Selisih: Rp {{ number_format($totals['asset'] - ($totals['liability'] + $totals['equity']), 2, ',', '.') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
