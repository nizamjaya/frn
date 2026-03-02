<div id="dashboard-sidebar-inner" class="flex flex-col pb-4 h-full overflow-y-auto no-scrollbar">
    <div class="mb-3 flex items-center justify-between px-2 pt-2" id="sidebar-header">
        <div id="sidebar-title" class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">
            Menu Utama
        </div>
        <button
            id="btn-hide-sidebar"
            type="button"
            class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-2 py-1 text-[10px] font-medium text-slate-600 shadow-sm hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 transition-colors">
            <span class="h-4 w-4 rounded-full bg-slate-900 text-[9px] font-semibold text-white dark:bg-slate-100 dark:text-slate-900 flex items-center justify-center">
                <x-icons.arrow-left class="h-2 w-2" />
            </span>
            <span id="btn-hide-text">Perkecil</span>
        </button>
    </div>

    @auth
    <div id="sidebar-profile-card" class="relative mb-6 mx-2 group">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-indigo-600/20 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative rounded-2xl border border-slate-200 bg-white/50 p-4 shadow-sm backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md hover:border-blue-300 dark:border-slate-700 dark:bg-slate-900/50 dark:hover:border-blue-700">
            <div class="flex items-center gap-4">
                <div class="relative shrink-0">
                    @if(Auth::user()->avatar_path)
                        <img src="{{ asset(Auth::user()->avatar_path) }}" alt="{{ Auth::user()->name }}" class="h-12 w-12 rounded-full object-cover shadow-sm ring-2 ring-white transition-all duration-300 group-hover:scale-105 group-hover:ring-blue-400 dark:ring-slate-800">
                    @else
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-slate-800 to-slate-900 text-sm font-bold text-white shadow-sm ring-2 ring-white transition-all duration-300 group-hover:scale-105 group-hover:ring-blue-400 dark:from-slate-100 dark:to-slate-300 dark:text-slate-900 dark:ring-slate-800">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-slate-900"></span>
                </div>
                <div id="sidebar-profile-text" class="min-w-0 flex-1">
                    <div class="text-[10px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Selamat Datang,
                    </div>
                    <div class="truncate text-sm font-bold text-slate-900 transition-colors duration-300 group-hover:text-blue-600 dark:text-slate-100 dark:group-hover:text-blue-400">
                        {{ Auth::user()->name }}
                    </div>
                    @if(Auth::user()->tagline)
                        <div class="truncate text-[11px] text-slate-500 transition-colors duration-300 group-hover:text-slate-600 dark:text-slate-400 dark:group-hover:text-slate-300">
                            {{ Auth::user()->tagline }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endauth

    <div class="space-y-4 px-2">
        
        <!-- Dashboard -->
        @can('view_dashboard')
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-blue-600 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-blue-400 transition-all group">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 group-hover:bg-blue-100 group-hover:scale-110 transition-all dark:bg-blue-900/20 dark:text-blue-400 dark:group-hover:bg-blue-900/40">
                <x-icons.grid class="h-5 w-5" />
            </div>
            <div class="min-w-0 flex-1 sidebar-text">
                <div class="truncate font-semibold">Dashboard</div>
                <div class="truncate text-[10px] text-slate-400 font-normal">Ringkasan aktivitas</div>
            </div>
        </a>
        @endcan

        <!-- Transaksi & Operasional -->
        <div x-data="{ open: {{ Request::is('sales*', 'purchases*', 'weigh-tickets*', 'transaction-reports*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-emerald-600 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-emerald-400 transition-all group text-left focus:outline-none">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 group-hover:bg-emerald-100 group-hover:scale-110 transition-all dark:bg-emerald-900/20 dark:text-emerald-400 dark:group-hover:bg-emerald-900/40">
                    <x-icons.cash class="h-5 w-5" />
                </div>
                <div class="min-w-0 flex-1 sidebar-text">
                    <div class="truncate font-semibold">Transaksi</div>
                    <div class="truncate text-[10px] text-slate-400 font-normal">Jual, Beli & Operasional</div>
                </div>
                <x-icons.chevron-right class="h-4 w-4 text-slate-400 transition-transform duration-200 sidebar-chevron" ::class="open ? 'rotate-90' : ''" />
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                @can('view_sales')
                <a href="{{ route('sales.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('sales.*') ? 'text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Penjualan
                </a>
                @endcan
                @can('view_purchases')
                <a href="{{ route('purchases.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('purchases.*') ? 'text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Pembelian
                </a>
                @endcan
                @can('view_weigh_tickets')
                <a href="{{ route('weigh-tickets.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('weigh-tickets.*') ? 'text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Tiket Timbang
                </a>
                @endcan
                @can('view_transaction_reports')
                <a href="{{ route('transaction-reports.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('transaction-reports.*') ? 'text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Total Transaksi
                </a>
                @endcan
            </div>
        </div>

        <!-- Stok & Produk -->
        <div x-data="{ open: {{ Request::is('stock-balances*', 'inventory*', 'materials*', 'categories*', 'price-lists*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-purple-600 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-purple-400 transition-all group text-left focus:outline-none">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600 group-hover:bg-purple-100 group-hover:scale-110 transition-all dark:bg-purple-900/20 dark:text-purple-400 dark:group-hover:bg-purple-900/40">
                    <x-icons.box class="h-5 w-5" />
                </div>
                <div class="min-w-0 flex-1 sidebar-text">
                    <div class="truncate font-semibold">Logistik</div>
                    <div class="truncate text-[10px] text-slate-400 font-normal">Stok, Produk & Harga</div>
                </div>
                <x-icons.chevron-right class="h-4 w-4 text-slate-400 transition-transform duration-200 sidebar-chevron" ::class="open ? 'rotate-90' : ''" />
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                @can('view_stock_balances')
                <a href="{{ route('stock-balances.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('stock-balances.*') ? 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Saldo Stok
                </a>
                @endcan
                @can('view_inventory')
                <a href="{{ route('inventory.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('inventory.*') ? 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Mutasi Stok
                </a>
                @endcan
                @can('view_products')
                <a href="{{ route('materials.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('materials.*') ? 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Produk / Barang
                </a>
                @endcan
                @can('view_categories')
                <a href="{{ route('categories.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('categories.*') ? 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Kategori
                </a>
                @endcan
                @can('view_price_lists')
                <a href="{{ route('price-lists.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('price-lists.*') ? 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Harga Harian
                </a>
                @endcan
            </div>
        </div>

        <!-- Keuangan -->
        <div x-data="{ open: {{ Request::is('cash-books*', 'expenses*', 'customer-credits*', 'bank-loans*', 'journals*', 'accounts*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-rose-600 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-rose-400 transition-all group text-left focus:outline-none">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600 group-hover:bg-rose-100 group-hover:scale-110 transition-all dark:bg-rose-900/20 dark:text-rose-400 dark:group-hover:bg-rose-900/40">
                    <x-icons.wallet class="h-5 w-5" />
                </div>
                <div class="min-w-0 flex-1 sidebar-text">
                    <div class="truncate font-semibold">Keuangan</div>
                    <div class="truncate text-[10px] text-slate-400 font-normal">Kas, Hutang & Akuntansi</div>
                </div>
                <x-icons.chevron-right class="h-4 w-4 text-slate-400 transition-transform duration-200 sidebar-chevron" ::class="open ? 'rotate-90' : ''" />
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                @can('view_cash_book')
                <a href="{{ route('cash-books.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('cash-books.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Buku Kas
                </a>
                @endcan
                @can('view_finance')
                <a href="{{ route('expenses.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('expenses.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Pengeluaran
                </a>
                @endcan
                @can('view_customer_credits')
                <a href="{{ route('customer-credits.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('customer-credits.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Bon Customer
                </a>
                @endcan
                @can('view_bank_loans')
                <a href="{{ route('bank-loans.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('bank-loans.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Pinjaman Bank
                </a>
                @endcan
                @can('view_journals')
                <a href="{{ route('journals.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('journals.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Jurnal Akuntansi
                </a>
                @endcan
                @can('view_accounts')
                <a href="{{ route('accounts.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('accounts.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Chart of Accounts
                </a>
                @endcan
            </div>
        </div>

        <!-- Laporan Keuangan -->
        @can('view_reports')
        <div x-data="{ open: {{ Request::is('reports*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-teal-600 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-teal-400 transition-all group text-left focus:outline-none">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-50 text-teal-600 group-hover:bg-teal-100 group-hover:scale-110 transition-all dark:bg-teal-900/20 dark:text-teal-400 dark:group-hover:bg-teal-900/40">
                    <x-icons.file-text class="h-5 w-5" />
                </div>
                <div class="min-w-0 flex-1 sidebar-text">
                    <div class="truncate font-semibold">Laporan</div>
                    <div class="truncate text-[10px] text-slate-400 font-normal">Laba Rugi & Neraca</div>
                </div>
                <x-icons.chevron-right class="h-4 w-4 text-slate-400 transition-transform duration-200 sidebar-chevron" ::class="open ? 'rotate-90' : ''" />
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                @can('view_financial_reports')
                    <a href="{{ route('reports.profit-loss') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('reports.profit-loss') ? 'text-teal-600 bg-teal-50 dark:bg-teal-900/20 dark:text-teal-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                        Laporan Laba Rugi
                    </a>
                @endcan
                @can('view_financial_reports')
                    <a href="{{ route('reports.balance-sheet') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('reports.balance-sheet') ? 'text-teal-600 bg-teal-50 dark:bg-teal-900/20 dark:text-teal-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                        Laporan Neraca
                    </a>
                @endcan
                <a href="{{ route('reports.debt-receivable') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('reports.debt-receivable') ? 'text-teal-600 bg-teal-50 dark:bg-teal-900/20 dark:text-teal-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Hutang & Piutang
                </a>
            </div>
        </div>
        @endcan

        <!-- Relasi & User -->
        <div x-data="{ open: {{ Request::is('customers*', 'suppliers*', 'users*', 'user-access*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-cyan-600 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-cyan-400 transition-all group text-left focus:outline-none">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-cyan-50 text-cyan-600 group-hover:bg-cyan-100 group-hover:scale-110 transition-all dark:bg-cyan-900/20 dark:text-cyan-400 dark:group-hover:bg-cyan-900/40">
                    <x-icons.users class="h-5 w-5" />
                </div>
                <div class="min-w-0 flex-1 sidebar-text">
                    <div class="truncate font-semibold">Relasi</div>
                    <div class="truncate text-[10px] text-slate-400 font-normal">Mitra & Pengguna</div>
                </div>
                <x-icons.chevron-right class="h-4 w-4 text-slate-400 transition-transform duration-200 sidebar-chevron" ::class="open ? 'rotate-90' : ''" />
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                @can('view_partners')
                <a href="{{ route('customers.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('customers.*') ? 'text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 dark:text-cyan-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Customers
                </a>
                <a href="{{ route('suppliers.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('suppliers.*') ? 'text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 dark:text-cyan-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Suppliers
                </a>
                @endcan
                @can('view_users')
                <a href="{{ route('users.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('users.*') ? 'text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 dark:text-cyan-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Users Management
                </a>
                @endcan
                @can('manage_user_access')
                <a href="{{ route('user-access.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('user-access.*') ? 'text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 dark:text-cyan-400' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    User Access
                </a>
                @endcan
            </div>
        </div>

        <!-- System -->
        @if(auth()->user()->hasRole(['administrator', 'kasir', 'owner']))
        <div x-data="{ open: {{ Request::is('data-management*') ? 'true' : 'false' }} }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-white transition-all group text-left focus:outline-none">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600 group-hover:bg-slate-200 group-hover:scale-110 transition-all dark:bg-slate-800 dark:text-slate-400 dark:group-hover:bg-slate-700">
                    <x-icons.device-floppy class="h-5 w-5" />
                </div>
                <div class="min-w-0 flex-1 sidebar-text">
                    <div class="truncate font-semibold">System</div>
                    <div class="truncate text-[10px] text-slate-400 font-normal">Maintenance & Data</div>
                </div>
                <x-icons.chevron-right class="h-4 w-4 text-slate-400 transition-transform duration-200 sidebar-chevron" ::class="open ? 'rotate-90' : ''" />
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                <a href="{{ route('data-management.index') }}" class="block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('data-management.*') ? 'text-slate-900 bg-slate-100 dark:bg-slate-800 dark:text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800/50' }} transition-colors">
                    Manajemen Data
                </a>
            </div>
        </div>
        @endif

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var sidebarInner = document.getElementById('dashboard-sidebar-inner');
    var sidebarAside = document.getElementById('dashboard-sidebar');
    var btnToggle = document.getElementById('btn-hide-sidebar');
    var profileCard = document.getElementById('sidebar-profile-card');
    var stateKey = 'dashboard_sidebar_collapsed';

    function applyState(collapsed) {
        if (!sidebarInner) return;
        
        var sidebarHeader = document.getElementById('sidebar-header');
        var sidebarTitle = document.getElementById('sidebar-title');
        var btnHideText = document.getElementById('btn-hide-text');
        var sidebarTexts = document.querySelectorAll('.sidebar-text');
        var sidebarChevrons = document.querySelectorAll('.sidebar-chevron');

        if (collapsed) {
            sidebarInner.style.width = '4.5rem'; // Increased slightly for better icon fit
            sidebarInner.style.overflowX = 'hidden'; // Hide horizontal overflow
            
            if (sidebarAside) {
                sidebarAside.classList.remove('w-64');
                sidebarAside.classList.add('w-[4.5rem]');
            }
            if (profileCard) {
                profileCard.style.display = 'none';
            }
            if (sidebarTitle) sidebarTitle.style.display = 'none';
            if (btnHideText) btnHideText.style.display = 'none';
            
            // Hide all texts and chevrons
            sidebarTexts.forEach(el => el.style.display = 'none');
            sidebarChevrons.forEach(el => el.style.display = 'none');

            if (sidebarHeader) {
                sidebarHeader.classList.remove('justify-between');
                sidebarHeader.classList.add('justify-center');
            }
            if (btnToggle) {
                btnToggle.querySelector('x-icons\\.arrow-left')?.classList.add('rotate-180'); // Optional visual cue
            }
        } else {
            sidebarInner.style.width = '';
            sidebarInner.style.overflowX = '';
            
            if (sidebarAside) {
                sidebarAside.classList.remove('w-[4.5rem]');
                sidebarAside.classList.add('w-64');
            }
            if (profileCard) {
                profileCard.style.display = '';
            }
            if (sidebarTitle) sidebarTitle.style.display = '';
            if (btnHideText) btnHideText.style.display = '';
            
            // Show all texts and chevrons
            sidebarTexts.forEach(el => el.style.display = '');
            sidebarChevrons.forEach(el => el.style.display = '');

            if (sidebarHeader) {
                sidebarHeader.classList.remove('justify-center');
                sidebarHeader.classList.add('justify-between');
            }
        }
    }

    var stored = localStorage.getItem(stateKey) === '1';
    applyState(stored);

    if (btnToggle) {
        btnToggle.addEventListener('click', function () {
            stored = !stored;
            localStorage.setItem(stateKey, stored ? '1' : '0');
            applyState(stored);
        });
    }
});
</script>
@endpush