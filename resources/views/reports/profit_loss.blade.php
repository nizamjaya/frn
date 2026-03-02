@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between mb-6 print:hidden">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    Laporan Laba Rugi (Profit & Loss)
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
                                    <span class="text-sm font-medium text-slate-500 dark:text-slate-400" aria-current="page">Laporan Laba Rugi</span>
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
                <form method="GET" class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-2">
                        <label for="from" class="block text-sm font-medium leading-6 text-slate-900 dark:text-slate-200">Dari Tanggal</label>
                        <div class="mt-2">
                            <input type="date" name="from" id="from" value="{{ $from }}" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6 dark:bg-slate-900 dark:text-white dark:ring-slate-700 dark:focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="to" class="block text-sm font-medium leading-6 text-slate-900 dark:text-slate-200">Sampai Tanggal</label>
                        <div class="mt-2">
                            <input type="date" name="to" id="to" value="{{ $to }}" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6 dark:bg-slate-900 dark:text-white dark:ring-slate-700 dark:focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="sm:col-span-2 flex items-end">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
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
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white uppercase tracking-wide">Laporan Laba Rugi</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Periode: {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}</p>
                </div>

                <div class="space-y-8">
                    <!-- Revenue Section -->
                    <div>
                        <div class="mb-4 pb-2 border-b border-slate-200 dark:border-slate-700">
                            <h3 class="text-lg font-bold text-blue-600 dark:text-blue-400 uppercase">Pendapatan (Revenue)</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                    @forelse($data['revenue'] as $row)
                                        <tr>
                                            <td class="whitespace-nowrap py-2 pl-0 pr-3 text-sm font-medium text-slate-500 dark:text-slate-400 w-[15%]">{{ $row['code'] }}</td>
                                            <td class="whitespace-nowrap py-2 px-3 text-sm text-slate-700 dark:text-slate-300">{{ $row['name'] }}</td>
                                            <td class="whitespace-nowrap py-2 pl-3 pr-0 text-sm text-right font-medium text-slate-900 dark:text-white w-[20%]">Rp {{ number_format($row['amount'], 2, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center py-4 text-sm text-slate-500 dark:text-slate-400">Tidak ada data pendapatan</td></tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr class="bg-slate-50 dark:bg-slate-900/50">
                                        <td colspan="2" class="py-3 pl-4 pr-3 text-base font-bold text-slate-900 dark:text-white">Total Pendapatan</td>
                                        <td class="py-3 pl-3 pr-4 text-base font-bold text-right text-slate-900 dark:text-white">Rp {{ number_format($totalRevenue, 2, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Expense Section -->
                    <div>
                        <div class="mb-4 pb-2 border-b border-slate-200 dark:border-slate-700">
                            <h3 class="text-lg font-bold text-red-600 dark:text-red-400 uppercase">Beban (Expense)</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                    @forelse($data['expense'] as $row)
                                        <tr>
                                            <td class="whitespace-nowrap py-2 pl-0 pr-3 text-sm font-medium text-slate-500 dark:text-slate-400 w-[15%]">{{ $row['code'] }}</td>
                                            <td class="whitespace-nowrap py-2 px-3 text-sm text-slate-700 dark:text-slate-300">{{ $row['name'] }}</td>
                                            <td class="whitespace-nowrap py-2 pl-3 pr-0 text-sm text-right font-medium text-slate-900 dark:text-white w-[20%]">Rp {{ number_format($row['amount'], 2, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center py-4 text-sm text-slate-500 dark:text-slate-400">Tidak ada data beban</td></tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr class="bg-slate-50 dark:bg-slate-900/50">
                                        <td colspan="2" class="py-3 pl-4 pr-3 text-base font-bold text-slate-900 dark:text-white">Total Beban</td>
                                        <td class="py-3 pl-3 pr-4 text-base font-bold text-right text-slate-900 dark:text-white">Rp {{ number_format($totalExpense, 2, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Net Income Section -->
                    <div class="rounded-md p-6 border {{ $netIncome >= 0 ? 'bg-emerald-50 border-emerald-200 dark:bg-emerald-900/20 dark:border-emerald-800' : 'bg-rose-50 border-rose-200 dark:bg-rose-900/20 dark:border-rose-800' }}">
                        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                            <h3 class="text-xl font-bold uppercase {{ $netIncome >= 0 ? 'text-emerald-800 dark:text-emerald-400' : 'text-rose-800 dark:text-rose-400' }}">
                                Laba/Rugi Bersih (Net Income)
                            </h3>
                            <h3 class="text-2xl font-bold {{ $netIncome >= 0 ? 'text-emerald-700 dark:text-emerald-300' : 'text-rose-700 dark:text-rose-300' }}">
                                Rp {{ number_format($netIncome, 2, ',', '.') }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
