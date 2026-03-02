@extends('layouts.app')
@section('title','Dashboard')
@section('content')
    <div class="space-y-6">
        <!-- ===================================== -->
        <!-- COMPANY HEADER SECTION                 -->
        <!-- ===================================== -->
        <div class="rounded-2xl border border-slate-100 bg-white/50 p-1 shadow-sm backdrop-blur-sm dark:border-slate-700 dark:bg-slate-900">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-100 md:flex md:items-center md:justify-between dark:bg-slate-800 dark:ring-slate-700">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="h-20 w-20 rounded-xl object-cover shadow-sm ring-1 ring-slate-100 dark:ring-slate-700">
                    <div>
                        <h2 class="text-xl font-bold tracking-tight text-slate-800 dark:text-slate-100">FATHUR ROMY NIZAM JAYA GROUP</h2>
                        <div class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            <p>Jl. Pura Demak No. 99 Batannyuh, Denpasar - Bali</p>
                            <p class="mt-1 text-xs">
                                <span class="font-medium text-slate-600 dark:text-slate-300">Telepon:</span> 081338640021
                                <span class="mx-2 text-slate-300 dark:text-slate-600">•</span>
                                <span class="font-medium text-slate-600 dark:text-slate-300">WhatsApp:</span> 081936038183
                            </p>
                        </div>
                    </div>
                </div>
                <div class="hidden max-w-md border-l border-slate-100 pl-6 text-right text-sm text-slate-500 md:block dark:border-slate-700 dark:text-slate-400">
                    <figure>
                        <blockquote class="mb-2 italic text-slate-600 dark:text-slate-300">
                            "Dan katakanlah: Bekerjalah kamu, maka Allah akan melihat pekerjaanmu, begitu juga Rasul-Nya dan orang-orang mukmin…"
                        </blockquote>
                        <figcaption class="text-xs font-medium text-sky-600 dark:text-sky-400">
                            📖 QS. At-Taubah: 105
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
        <!-- ===================================== -->
        <!-- END COMPANY HEADER SECTION             -->
        <!-- ===================================== -->

        <!-- ===================================== -->
        <!-- TRANSACTION SUMMARY CARDS              -->
        <!-- Total pembelian, penjualan, pengeluaran -->
        <!-- ===================================== -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            <!-- Total Pembelian Card -->
            <a href="{{ route('purchases.index') }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-sky-100/60 transition-transform group-hover:scale-110 dark:bg-sky-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-sky-600/80 dark:text-sky-400">Total Pembelian</div>
                    <div class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-sky-100 text-[10px] font-bold text-sky-700 dark:bg-sky-900/40 dark:text-sky-300">
                            BL
                        </span>
                        <span>Transaksi Pembelian</span>
                    </div>
                </div>
            </a>
            
            <!-- Total Penjualan Card -->
            <a href="{{ route('sales.index') }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-emerald-100/60 transition-transform group-hover:scale-110 dark:bg-emerald-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-emerald-600/80 dark:text-emerald-400">Total Penjualan</div>
                    <div class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                            JP
                        </span>
                        <span>Transaksi Penjualan</span>
                    </div>
                </div>
            </a>

            <!-- Total Pengeluaran Card -->
            <a href="{{ route('expenses.index') }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-orange-100/60 transition-transform group-hover:scale-110 dark:bg-orange-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-orange-600/80 dark:text-orange-400">Total Pengeluaran (Hari Ini)</div>
                    <div class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">Rp {{ number_format($totalOutflowsToday, 0, ',', '.') }}</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-orange-100 text-[10px] font-bold text-orange-700 dark:bg-orange-900/40 dark:text-orange-300">
                            OUT
                        </span>
                        <span>Expenses + Purchases</span>
                    </div>
                </div>
            </a>

            <!-- Sisa Kas Card -->
            <a href="{{ route('cash-books.index') }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-blue-100/60 transition-transform group-hover:scale-110 dark:bg-blue-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-blue-600/80 dark:text-blue-400">Sisa Kas (Operasional)</div>
                    <div class="text-2xl font-bold tracking-tight text-blue-700 dark:text-blue-300">Rp {{ number_format($total, 0, ',', '.') }}</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 text-[10px] font-bold">
                            KAS
                        </span>
                        <span>Saldo kas tersedia</span>
                    </div>
                </div>
            </a>
        </div>
        <!-- ===================================== -->
        <!-- END TRANSACTION SUMMARY CARDS         -->
        <!-- ===================================== -->

        <!-- ===================================== -->
        <!-- INVENTORY MOVEMENT CARDS             -->
        <!-- Barang masuk, keluar, total stok    -->
        <!-- ===================================== -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
            <!-- Barang Masuk Card -->
            <a href="{{ route('inventory.index') }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-emerald-100/60 transition-transform group-hover:scale-110 dark:bg-emerald-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-emerald-600/80 dark:text-emerald-400">Barang Masuk (Hari Ini)</div>
                    <div class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">{{ number_format($totalInToday, 2, ',', '.') }} kg</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                            IN
                        </span>
                        <span>Pergerakan Stok Masuk</span>
                    </div>
                </div>
            </a>

            <!-- Barang Keluar Card -->
            <a href="{{ route('inventory.index') }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-red-100/60 transition-transform group-hover:scale-110 dark:bg-red-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-red-600/80 dark:text-red-400">Barang Keluar (Hari Ini)</div>
                    <div class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">{{ number_format($totalOutToday, 2, ',', '.') }} kg</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-red-100 text-[10px] font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                            OUT
                        </span>
                        <span>Pergerakan Stok Keluar</span>
                    </div>
                </div>
            </a>

            <!-- Total Stok Card -->
            <a href="{{ route('stock-balances.index') }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-purple-100/60 transition-transform group-hover:scale-110 dark:bg-purple-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-purple-600/80 dark:text-purple-400">Total Semua Stok</div>
                    <div class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">{{ number_format($totalStockKg, 2, ',', '.') }} kg</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-purple-100 text-[10px] font-bold text-purple-700 dark:bg-purple-900/40 dark:text-purple-300">
                            STK
                        </span>
                        <span>Total Stok Tersedia</span>
                    </div>
                </div>
            </a>
        </div>
        <!-- ===================================== -->
        <!-- END INVENTORY MOVEMENT CARDS          -->
        <!-- ===================================== -->

        <!-- ===================================== -->
        <!-- DEBT & RECEIVABLE CARDS               -->
        <!-- Hutang dagang dan piutang dagang     -->
        <!-- ===================================== -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            @if($unpaidDebts > 0)
            <!-- Hutang Dagang Card -->
            <a href="{{ route('purchases.index', ['status' => 'draft']) }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-red-100/60 transition-transform group-hover:scale-110 dark:bg-red-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-red-600/80 dark:text-red-400">Hutang Dagang</div>
                    <div class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">Rp {{ number_format($unpaidDebts, 0, ',', '.') }}</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-red-100 text-[10px] font-bold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                            HD
                        </span>
                        <span>Belum Dibayar (Supplier)</span>
                    </div>
                </div>
            </a>
            @endif

            @if($unpaidReceivables > 0)
            <!-- Piutang Dagang Card -->
            <a href="{{ route('sales.index', ['status' => 'draft']) }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-sky-100/60 transition-transform group-hover:scale-110 dark:bg-sky-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-sky-600/80 dark:text-sky-400">Piutang Dagang</div>
                    <div class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">Rp {{ number_format($unpaidReceivables, 0, ',', '.') }}</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-sky-100 text-[10px] font-bold text-sky-700 dark:bg-sky-900/40 dark:text-sky-300">
                            PD
                        </span>
                        <span>Belum Dibayar (Customer)</span>
                    </div>
                </div>
            </a>
            @endif
        </div>
        <!-- ===================================== -->
        <!-- END DEBT & RECEIVABLE CARDS            -->
        <!-- ===================================== -->

        <!-- ===================================== -->
        <!-- STOCK MOVEMENT ANALYSIS               -->
        <!-- Fast, slow, dan dead moving         -->
        <!-- ===================================== -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            <!-- Fast Moving Card -->
            <div class="flex flex-col rounded-xl border border-slate-200 bg-white/90 shadow-sm backdrop-blur-sm dark:border-slate-700 dark:bg-slate-900">
                <div class="border-b border-slate-50 px-4 py-3 dark:border-slate-700">
                    <h3 class="text-sm font-bold text-emerald-700 dark:text-emerald-400">Fast Moving (30 Hari)</h3>
                </div>
                <div class="divide-y divide-slate-50 dark:divide-slate-800">
                    @forelse($fastMoving as $item)
                    <div class="px-4 py-3 text-sm transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/50">
                        <a href="{{ route('stock-balances.index', ['search' => $item->material->name]) }}" class="block font-medium text-slate-800 hover:text-emerald-600 dark:text-slate-100 dark:hover:text-emerald-400">
                            {{ $item->material->name }}
                        </a>
                        <div class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ $item->count }} Transaksi</div>
                    </div>
                    @empty
                    <div class="px-4 py-6 text-center text-xs text-slate-400 dark:text-slate-500">
                        Belum ada data
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Slow Moving Card -->
            <div class="flex flex-col rounded-xl border border-slate-200 bg-white/90 shadow-sm backdrop-blur-sm dark:border-slate-700 dark:bg-slate-900">
                <div class="border-b border-slate-50 px-4 py-3 dark:border-slate-700">
                    <h3 class="text-sm font-bold text-amber-700 dark:text-amber-400">Slow Moving (90 Hari)</h3>
                </div>
                <div class="divide-y divide-slate-50 dark:divide-slate-800">
                    @forelse($slowMoving as $item)
                    <div class="px-4 py-3 text-sm transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/50">
                        <a href="{{ route('stock-balances.index', ['search' => $item->material->name]) }}" class="block font-medium text-slate-800 hover:text-amber-600 dark:text-slate-100 dark:hover:text-amber-400">
                            {{ $item->material->name }}
                        </a>
                        <div class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ $item->count }} Transaksi</div>
                    </div>
                    @empty
                    <div class="px-4 py-6 text-center text-xs text-slate-400 dark:text-slate-500">
                        Tidak ada slow moving
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Dead Moving Card -->
            <div class="flex flex-col rounded-xl border border-slate-200 bg-white/90 shadow-sm backdrop-blur-sm dark:border-slate-700 dark:bg-slate-900">
                <div class="border-b border-slate-50 px-4 py-3 dark:border-slate-700">
                    <h3 class="text-sm font-bold text-red-700 dark:text-red-400">Dead Moving (&gt;90 Hari)</h3>
                </div>
                <div class="divide-y divide-slate-50 dark:divide-slate-800">
                    @forelse($deadMoving as $item)
                    <div class="px-4 py-3 text-sm transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/50">
                        <a href="{{ route('stock-balances.index', ['search' => $item->material->name]) }}" class="block font-medium text-slate-800 hover:text-red-600 dark:text-slate-100 dark:hover:text-red-400">
                            {{ $item->material->name }}
                        </a>
                        <div class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Stok: {{ $item->quantity_on_hand }}</div>
                    </div>
                    @empty
                    <div class="px-4 py-6 text-center text-xs text-slate-400 dark:text-slate-500">
                        Tidak ada dead moving
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        <!-- ===================================== -->
        <!-- END STOCK MOVEMENT ANALYSIS          -->
        <!-- ===================================== -->

        <!-- ===================================== -->
        <!-- ACTIVE PARTNERS SECTION               -->
        <!-- Supplier dan customer aktif           -->
        <!-- ===================================== -->
        <div class="rounded-xl border border-slate-200 bg-white/90 shadow-sm backdrop-blur-sm dark:border-slate-700 dark:bg-slate-900">
            <div class="px-4 py-3 border-b border-slate-50 dark:border-slate-700">
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200">Partner Aktif (90 Hari)</h3>
            </div>
            <div class="px-4 py-4">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Supplier Aktif Section -->
                    <div>
                        <div class="mb-3 flex items-center justify-between">
                            <div class="text-sm font-medium text-slate-600 dark:text-slate-400">Supplier Aktif</div>
                            <div class="text-xs font-bold text-sky-600 dark:text-sky-400">{{ $activeSuppliersCount }} total</div>
                        </div>
                        @forelse($activeSuppliers as $supplier)
                            <div class="mb-2 flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 dark:bg-slate-800">
                                <div class="flex-1 text-sm font-medium text-slate-700 dark:text-slate-300 truncate">{{ $supplier->name }}</div>
                                <div class="ml-2 text-xs font-bold text-sky-600 dark:text-sky-400">{{ $supplier->transaction_count }} trx</div>
                            </div>
                        @empty
                            <div class="text-center text-xs text-slate-400 dark:text-slate-500">
                                Tidak ada supplier aktif
                            </div>
                        @endforelse
                    </div>
                    
                    <!-- Customer Aktif Section -->
                    <div>
                        <div class="mb-3 flex items-center justify-between">
                            <div class="text-sm font-medium text-slate-600 dark:text-slate-400">Customer Aktif</div>
                            <div class="text-xs font-bold text-emerald-600 dark:text-emerald-400">{{ $activeCustomersCount }} total</div>
                        </div>
                        @forelse($activeCustomers as $customer)
                            <div class="mb-2 flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 dark:bg-slate-800">
                                <div class="flex-1 text-sm font-medium text-slate-700 dark:text-slate-300 truncate">{{ $customer->name }}</div>
                                <div class="ml-2 text-xs font-bold text-emerald-600 dark:text-emerald-400">{{ $customer->transaction_count }} trx</div>
                            </div>
                        @empty
                            <div class="text-center text-xs text-slate-400 dark:text-slate-500">
                                Tidak ada customer aktif
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <!-- ===================================== -->
        <!-- END ACTIVE PARTNERS SECTION          -->
        <!-- ===================================== -->

        <!-- ===================================== -->
        <!-- FINANCIAL SUMMARY CARDS               -->
        <!-- Saldo bon customer & pinjaman bank  -->
        <!-- ===================================== -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <!-- Saldo Bon Customer Card -->
            <a href="{{ route('customer-credits.index') }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-indigo-100/60 transition-transform group-hover:scale-110 dark:bg-indigo-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-indigo-600/80 dark:text-indigo-400">Saldo Bon Customer</div>
                    <div class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">Rp {{ number_format($customerCreditBalance, 0, ',', '.') }}</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-[10px] font-bold text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">
                            BC
                        </span>
                        <span>Deposit / Kredit Aktif</span>
                    </div>
                </div>
            </a>

            <!-- Sisa Pinjaman Bank Card -->
            <a href="{{ route('bank-loans.index') }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white/90 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800/50">
                <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 translate-y--8 rounded-full bg-orange-100/60 transition-transform group-hover:scale-110 dark:bg-orange-900/10"></div>
                <div class="relative flex flex-col gap-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-orange-600/80 dark:text-orange-400">Sisa Pinjaman Bank</div>
                    <div class="text-2xl font-bold tracking-tight text-slate-800 dark:text-slate-100">Rp {{ number_format($bankLoanBalance, 0, ',', '.') }}</div>
                    <div class="mt-1 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-orange-100 text-[10px] font-bold text-orange-700 dark:bg-orange-900/40 dark:text-orange-300">
                            PB
                        </span>
                        <span>Pokok Belum Lunas</span>
                    </div>
                </div>
            </a>
        </div>
        <!-- ===================================== -->
        <!-- END FINANCIAL SUMMARY CARDS            -->
        <!-- ===================================== -->
    </div>
@endsection
