<!DOCTYPE html>
<html lang="en" class="bg-gray-50 text-gray-900 dark:bg-slate-950 dark:text-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title')@else SIBES @endif</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div id="flash-data" 
         data-success="{{ session('success') }}"
         data-error="{{ session('error') }}"
         data-warning="{{ session('warning') }}"
         data-validation-errors="{{ $errors->any() ? '1' : '0' }}"
         style="display: none;"></div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <div class="min-h-screen flex flex-col">
        <header class="sticky top-0 z-40 border-b border-gray-300 bg-white/95 backdrop-blur dark:border-gray-300 dark:bg-gray-900/90">
            <div class="mx-auto flex h-14 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button"
                            class="inline-flex items-center justify-center rounded-md p-1.5 text-gray-600 hover:bg-gray-100 md:hidden"
                            aria-label="Toggle navigation"
                            onclick="toggleMobileMenu()">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                    <a href="{{ route('home') }}" class="group flex items-center gap-2 sm:gap-3 transition-transform duration-300 hover:scale-[1.02]">
                        <!-- FRN Typography Icon -->
                        <div class="relative flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center overflow-hidden rounded-lg sm:rounded-xl bg-gray-900 text-white shadow-md ring-1 ring-gray-200 transition-all duration-300 group-hover:bg-blue-600 group-hover:shadow-lg group-hover:ring-blue-400 dark:bg-gray-800 dark:ring-gray-700 dark:group-hover:bg-blue-500">
                            <span class="font-black text-xs sm:text-sm tracking-tighter transform group-hover:scale-110 transition-transform duration-300">FRN</span>
                            <div class="absolute inset-0 bg-gradient-to-tr from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        
                        <!-- SIBES Text & Tagline (Hidden on Mobile) -->
                        <div class="hidden sm:flex flex-col">
                            <span class="text-lg font-black tracking-tight leading-none text-gray-900 transition-colors duration-300 group-hover:text-blue-600 dark:text-gray-100 dark:group-hover:text-blue-400">
                                SIBES
                            </span>
                            <span class="text-[9px] font-bold uppercase tracking-widest text-gray-500 transition-colors duration-300 group-hover:text-gray-600 dark:text-gray-400 dark:group-hover:text-gray-300">
                                Sistem Informasi Besi Tua
                            </span>
                        </div>
                    </a>
                </div>
                <div class="hidden max-w-md flex-1 items-center md:flex">
                    <div class="relative w-full">
                        <input
                            id="desktop-menu-search"
                            type="text"
                            class="block w-full rounded-lg border border-gray-400 bg-gray-50 py-1.5 pl-8 pr-3 text-xs text-gray-900 placeholder:text-gray-500 shadow-sm focus:border-gray-600 focus:outline-none focus:ring-1 focus:ring-gray-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:placeholder:text-gray-500 dark:focus:border-gray-400 dark:focus:ring-gray-400"
                            placeholder="Cari menu cepat... (misal: penjualan, stok, laporan)"
                            autocomplete="off"
                        />
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2 text-gray-500 dark:text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 15.5 20 20m-3-8.5A6.5 6.5 0 1 1 4 11.5 6.5 6.5 0 0 1 17 11.5z" />
                            </svg>
                        </span>
                        <div id="desktop-menu-results" class="absolute left-0 right-0 top-full z-40 mt-1 hidden max-h-80 overflow-y-auto rounded-lg border border-gray-300 bg-gray-50 py-1 text-xs shadow-lg ring-1 ring-gray-900/10 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                            @auth
                            <a href="{{ route('home') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Home">
                                Home
                            </a>
                                @can('view_dashboard')
                                <a href="{{ route('dashboard') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Dashboard">
                                    Dashboard
                                </a>
                                @endcan

                                <!-- Transaksi -->
                                @can('view_sales')
                                <a href="{{ route('sales.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Penjualan Sales List">
                                    Penjualan
                                </a>
                                @endcan
                                @can('create_sales')
                                <a href="{{ route('sales.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Penjualan Create Sales Baru">
                                    Buat Penjualan Baru
                                </a>
                                @endcan

                                @can('view_purchases')
                                <a href="{{ route('purchases.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Pembelian Purchase List">
                                    Pembelian
                                </a>
                                @endcan
                                @can('create_purchases')
                                <a href="{{ route('purchases.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Pembelian Create Purchase Baru">
                                    Buat Pembelian Baru
                                </a>
                                @endcan

                                @can('view_expense')
                                <a href="{{ route('expenses.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Pengeluaran Expense List">
                                    Pengeluaran
                                </a>
                                @endcan
                                @can('create_expense')
                                <a href="{{ route('expenses.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Pengeluaran Create Expense Baru">
                                    Buat Pengeluaran Baru
                                </a>
                                @endcan

                                @can('view_weigh_tickets')
                                <a href="{{ route('weigh-tickets.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Tiket Timbang Weigh Ticket List">
                                    Tiket Timbang
                                </a>
                                @endcan
                                @can('create_weigh_tickets')
                                <a href="{{ route('weigh-tickets.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Tiket Timbang Create Weigh Ticket Baru">
                                    Buat Tiket Timbang Baru
                                </a>
                                @endcan

                                @can('view_transaction_reports')
                                <a href="{{ route('transaction-reports.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Laporan Transaksi Transaction Reports">
                                    Laporan Transaksi
                                </a>
                                @endcan
                                
                                @can('view_reports')
                                <a href="{{ route('reports.debt-receivable') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Laporan Hutang & Piutang Debt Receivable Report">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Hutang & Piutang
                                    </div>
                                </a>
                                @endcan

                                <!-- Relasi -->
                                @can('view_partners')
                                <a href="{{ route('customers.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Customer Customers Partner List">
                                    Customer
                                </a>
                                @endcan
                                @can('create_partners')
                                <a href="{{ route('customers.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Customer Create Partner Baru">
                                    Buat Customer Baru
                                </a>
                                @endcan

                                @can('view_partners')
                                <a href="{{ route('suppliers.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Supplier Suppliers Partner List">
                                    Supplier
                                </a>
                                @endcan
                                @can('create_partners')
                                <a href="{{ route('suppliers.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Supplier Create Partner Baru">
                                    Buat Supplier Baru
                                </a>
                                @endcan

                                @can('view_customer_credits')
                                <a href="{{ route('customer-credits.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Kredit Customer Piutang List">
                                    Kredit Customer
                                </a>
                                @endcan
                                @can('create_customer_credits')
                                <a href="{{ route('customer-credits.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Kredit Customer Create Credit Baru">
                                    Buat Kredit Customer Baru
                                </a>
                                @endcan

                                <!-- Logistik -->
                                @can('view_products')
                                <a href="{{ route('materials.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Material Produk Barang Inventory List">
                                    Material
                                </a>
                                @endcan
                                @can('create_products')
                                <a href="{{ route('materials.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Material Create Product Baru">
                                    Buat Material Baru
                                </a>
                                @endcan

                                @can('view_stock_balances')
                                <a href="{{ route('stock-balances.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Saldo Stok Stock Balance">
                                    Saldo Stok
                                </a>
                                @endcan

                                @can('view_inventory')
                                <a href="{{ route('inventory.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Mutasi Stok Inventory List">
                                    Mutasi Stok
                                </a>
                                @endcan
                                @can('adjust_inventory')
                                <a href="{{ route('inventory.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Mutasi Stok Create Inventory Adjustment Baru">
                                    Buat Mutasi Stok Baru
                                </a>
                                @endcan

                                @can('view_categories')
                                <a href="{{ route('categories.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Kategori Category List">
                                    Kategori
                                </a>
                                @endcan
                                @can('create_categories')
                                <a href="{{ route('categories.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Kategori Create Category Baru">
                                    Buat Kategori Baru
                                </a>
                                @endcan

                                @can('view_price_lists')
                                <a href="{{ route('price-lists.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Daftar Harga Price List">
                                    Daftar Harga
                                </a>
                                @endcan
                                @can('create_price_lists')
                                <a href="{{ route('price-lists.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Daftar Harga Create Price List Baru">
                                    Buat Daftar Harga Baru
                                </a>
                                @endcan

                                <!-- Keuangan & Laporan -->
                                @can('view_financial_reports')
                                <a href="{{ route('reports.profit-loss') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Laporan Laba Rugi Profit Loss">
                                    Laporan Laba Rugi
                                </a>
                                @endcan
                                @can('view_financial_reports')
                                <a href="{{ route('reports.balance-sheet') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Laporan Neraca Balance Sheet">
                                    Laporan Neraca
                                </a>
                                @endcan

                                @can('manage_journals')
                                <a href="{{ route('journals.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Jurnal Umum General Journal List">
                                    Jurnal Umum
                                </a>
                                @endcan
                                @can('create_journals')
                                <a href="{{ route('journals.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Jurnal Create Journal Baru">
                                    Buat Jurnal Baru
                                </a>
                                @endcan

                                @can('view_accounts')
                                <a href="{{ route('accounts.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Chart of Accounts Akun COA Accounting List">
                                    Chart of Accounts
                                </a>
                                @endcan
                                @can('create_accounts')
                                <a href="{{ route('accounts.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Akun Create Account Baru">
                                    Buat Akun Baru
                                </a>
                                @endcan

                                @can('view_cash_book')
                                <a href="{{ route('cash-books.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buku Kas Cash Book List">
                                    Buku Kas
                                </a>
                                @endcan
                                @can('create_cash_book')
                                <a href="{{ route('cash-books.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Buku Kas Create Cash Book Baru">
                                    Buat Buku Kas Baru
                                </a>
                                @endcan

                                @can('view_bank_loans')
                                <a href="{{ route('bank-loans.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Pinjaman Bank Bank Loans Hutang List">
                                    Pinjaman Bank
                                </a>
                                @endcan
                                @can('create_bank_loans')
                                <a href="{{ route('bank-loans.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat Pinjaman Create Bank Loan Baru">
                                    Buat Pinjaman Bank Baru
                                </a>
                                @endcan

                                <!-- System -->
                                @can('view_users')
                                <a href="{{ route('users.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Users Pengguna User Management List">
                                    Users Management
                                </a>
                                @endcan
                                @can('create_users')
                                <a href="{{ route('users.create') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Buat User Create User Baru">
                                    Buat User Baru
                                </a>
                                @endcan

                                @can('manage_user_access')
                                <a href="{{ route('user-access.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="User Access Akses Pengguna Permissions Roles">
                                    User Access
                                </a>
                                @endcan

                                @if(auth()->user()->hasRole('administrator'))
                                <a href="{{ route('data-management.index') }}" class="desktop-menu-item block px-3 py-1.5 text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white" data-label="Data Management Manajemen Data Import Export Backup">
                                    Manajemen Data
                                </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border-2 border-gray-600 bg-gray-100 text-gray-800 shadow-md transition-all duration-300 hover:bg-gray-200 hover:border-gray-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500/50 dark:border-gray-500 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700 dark:hover:border-gray-400 dark:hover:shadow-lg dark:focus:ring-blue-400/50"
                            aria-label="Toggle theme"
                            title="Ganti mode terang/gelap"
                            data-theme-toggle
                            onclick="toggleTheme()">
                        <x-icons.moon class="h-4 w-4 block dark:hidden" />
                        <x-icons.sun class="h-4 w-4 hidden dark:block" />
                    </button>
                    @auth
                        @php
                            $unpaidDebts = \App\Models\Purchase::where('status', '!=', 'paid')->get()->sum(function ($p) {
                                return $p->total_amount - ($p->payments ? $p->payments->sum('amount') : 0);
                            });
                            $unpaidReceivables = \App\Models\Sale::where('status', '!=', 'paid')->get()->sum(function ($s) {
                                return $s->total_amount - ($s->payments ? $s->payments->sum('amount') : 0);
                            });
                            // Tambahkan sisa pinjaman bank - gunakan outstanding calculation yang sama seperti di bank_loans/index
                            $unpaidBankLoans = \App\Models\BankLoan::where('status', '!=', 'paid')->get()->sum(function ($bl) {
                                $disbursed = $bl->transactions ? $bl->transactions->where('type', 'disbursement')->sum('amount') : 0;
                                $repaid = $bl->transactions ? $bl->transactions->where('type', 'repayment')->sum('amount') : 0;
                                $outstanding = $disbursed - $repaid;
                                return max(0, $outstanding); // Pastikan tidak negatif
                            });
                            // Tambahkan sisa bon customer - gunakan calculation yang sama seperti di customer_credits/index
                            $unpaidCustomerCredits = \App\Models\CustomerCredit::get()->sum(function ($cc) {
                                $used = $cc->applications ? $cc->applications->sum('amount_applied') : 0;
                                $remaining = max(0, $cc->amount - $used);
                                return $remaining;
                            });
                        @endphp
                        <!-- Notification Bell (Financial Summary: Debts, Receivables, Bank Loans, Customer Credits) -->
                        <div class="relative" x-data="{ open: false }">
                            <button type="button"
                                    @click="open = !open"
                                    @click.away="open = false"
                                    class="relative inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl border border-gray-300 bg-gray-50 ring-gray-900/10 transition-all duration-300 hover:bg-gray-100 hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/20 active:scale-95 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-500 dark:hover:bg-gray-700 dark:hover:text-blue-400"
                                    aria-label="Ringkasan keuangan: hutang, piutang, pinjaman bank, dan bon customer">
                                <x-icons.bell class="h-5 w-5 sm:h-6 sm:w-6 transition-transform duration-300 group-hover:rotate-12" />
                                
                                @if($unpaidDebts > 0 || $unpaidReceivables > 0 || $unpaidBankLoans > 0 || $unpaidCustomerCredits > 0)
                                    <span class="absolute -right-1 -top-1 flex h-4 w-4 sm:h-5 sm:w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white shadow-sm ring-2 ring-white dark:ring-gray-900">
                                        !
                                    </span>
                                    <span class="absolute -right-1 -top-1 h-4 w-4 sm:h-5 sm:w-5 animate-ping rounded-full bg-red-500 opacity-75"></span>
                                @endif
                            </button>

                            <!-- Dropdown Panel -->
                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                                 class="fixed inset-x-4 top-16 z-50 mt-0 origin-top rounded-2xl border border-gray-200 bg-white p-4 shadow-xl ring-1 ring-gray-900/5 backdrop-blur-sm dark:border-gray-700 dark:bg-gray-900/95 sm:absolute sm:left-auto sm:right-0 sm:top-full sm:mt-3 sm:w-96 sm:origin-top-right"
                                 style="display: none;">
                                
                                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-700">
                                    <h3 class="text-sm font-bold text-gray-800 dark:text-gray-100">
                                        Ringkasan Keuangan
                                    </h3>
                                    <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                                        Update Terkini
                                    </span>
                                </div>

                                <div class="space-y-3">
                                    <!-- Hutang Card -->
                                    <div class="group relative overflow-hidden rounded-xl border border-red-100 bg-red-50/50 p-3 transition-all hover:bg-red-50 dark:border-red-900/30 dark:bg-red-900/10 dark:hover:bg-red-900/20">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-500">Sisa Hutang</p>
                                                    <p class="text-sm font-bold text-gray-700 dark:text-gray-200">Wajib Bayar</p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="block text-lg font-black tracking-tight text-red-600 dark:text-red-400">
                                                    Rp {{ number_format($unpaidDebts, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Piutang Card -->
                                    <div class="group relative overflow-hidden rounded-xl border border-emerald-100 bg-emerald-50/50 p-3 transition-all hover:bg-emerald-50 dark:border-emerald-900/30 dark:bg-emerald-900/10 dark:hover:bg-emerald-900/20">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-500">Sisa Piutang</p>
                                                    <p class="text-sm font-bold text-gray-700 dark:text-gray-200">Akan Diterima</p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="block text-lg font-black tracking-tight text-emerald-600 dark:text-emerald-400">
                                                    Rp {{ number_format($unpaidReceivables, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pinjaman Bank Card -->
                                    @if($unpaidBankLoans > 0)
                                    <div class="group relative overflow-hidden rounded-xl border border-orange-100 bg-orange-50/50 p-3 transition-all hover:bg-orange-50 dark:border-orange-900/30 dark:bg-orange-900/10 dark:hover:bg-orange-900/20">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-100 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-500">Pinjaman Bank</p>
                                                    <p class="text-sm font-bold text-gray-700 dark:text-gray-200">Cicilan Tersisa</p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="block text-lg font-black tracking-tight text-orange-600 dark:text-orange-400">
                                                    Rp {{ number_format($unpaidBankLoans, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Bon Customer Card -->
                                    @if($unpaidCustomerCredits > 0)
                                    <div class="group relative overflow-hidden rounded-xl border border-purple-100 bg-purple-50/50 p-3 transition-all hover:bg-purple-50 dark:border-purple-900/30 dark:bg-purple-900/10 dark:hover:bg-purple-900/20">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-500">Bon Customer</p>
                                                    <p class="text-sm font-bold text-gray-700 dark:text-gray-200">Belum Dibayar</p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="block text-lg font-black tracking-tight text-purple-600 dark:text-purple-400">
                                                    Rp {{ number_format($unpaidCustomerCredits, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="mt-4 border-t border-gray-100 pt-3 text-center dark:border-gray-700">
                                    <a href="{{ route('dashboard') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700 hover:underline dark:text-blue-400 dark:hover:text-blue-300">
                                        Lihat Detail Laporan &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('users.show', Auth::user()) }}" class="group flex items-center gap-x-3 rounded-full py-1 pl-3 pr-1 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors mr-2">
                            <div class="hidden flex-col items-end text-right text-xs sm:flex">
                                <span class="font-medium text-gray-900 dark:text-gray-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ Auth::user()->name }}</span>
                                <span class="text-gray-500 dark:text-gray-500">{{ Auth::user()->email }}</span>
                            </div>
                            @if(Auth::user()->avatar_path)
                                <img src="{{ asset(Auth::user()->avatar_path) }}" alt="{{ Auth::user()->name }}" class="h-8 w-8 rounded-full object-cover ring-2 ring-white dark:ring-gray-900 sm:h-9 sm:w-9 shadow-sm">
                            @else
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-900 text-xs font-semibold text-white ring-2 ring-white sm:h-9 sm:w-9 dark:bg-gray-100 dark:text-gray-900 dark:ring-gray-900 shadow-sm">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center rounded-md bg-gray-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-gray-700 dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200">
                                Logout
                            </button>
                        </form>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}" class="inline-flex items-center rounded-md bg-gray-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-gray-700 dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200">
                            Login
                        </a>
                    @endguest
                </div>
            </div>
            <div id="mobile-menu" class="border-t border-gray-300 bg-white dark:border-gray-300 dark:bg-gray-900 md:hidden hidden">
                <div class="mx-auto max-w-7xl px-4 py-3 text-sm text-gray-700 dark:text-gray-100">
                    <div class="mb-3">
                        <label for="mobile-menu-search" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-500">
                            Cari menu
                        </label>
                        <div class="mt-1 relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2 text-gray-500 dark:text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 15.5 20 20m-3-8.5A6.5 6.5 0 1 1 4 11.5 6.5 6.5 0 0 1 17 11.5z" />
                                </svg>
                            </span>
                            <input
                                id="mobile-menu-search"
                                type="text"
                                class="block w-full rounded-md border border-gray-400 bg-gray-50 py-1.5 pl-8 pr-2 text-xs text-gray-900 placeholder:text-gray-500 focus:border-gray-600 focus:outline-none focus:ring-1 focus:ring-gray-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:placeholder:text-gray-500 dark:focus:border-gray-400 dark:focus:ring-gray-400"
                                placeholder="Ketik nama menu, misal: penjualan, stok, laporan..."
                                autocomplete="off"
                            />
                        </div>
                    </div>
                    <div id="mobile-menu-results" class="max-h-[75vh] space-y-2 overflow-y-auto pt-2 pb-4 custom-scrollbar">
                        <!-- Dashboard -->
                        @can('view_dashboard')
                        <a href="{{ route('dashboard') }}" class="mobile-menu-item flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-blue-600 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-blue-400 transition-all" data-label="Dashboard">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-900/20 dark:text-blue-400">
                                <x-icons.grid class="h-5 w-5" />
                            </div>
                            <div class="flex-1">
                                <div class="font-semibold">Dashboard</div>
                                <div class="text-[10px] text-gray-500 font-normal">Ringkasan aktivitas</div>
                            </div>
                        </a>
                        @endcan

                        <!-- Transaksi -->
                        <div x-data="{ open: {{ Request::is('sales*', 'purchases*', 'weigh-tickets*', 'transaction-reports*') ? 'true' : 'false' }} }" class="space-y-1">
                            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-emerald-400 transition-all group text-left focus:outline-none">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20 dark:text-emerald-400">
                                    <x-icons.cash class="h-5 w-5" />
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold">Transaksi</div>
                                    <div class="text-[10px] text-gray-500 font-normal">Jual, Beli & Operasional</div>
                                </div>
                                <x-icons.chevron-right class="h-4 w-4 text-gray-500 transition-transform duration-200" ::class="open ? 'rotate-90' : ''" />
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                                @can('view_sales')
                                <a href="{{ route('sales.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('sales.*') ? 'text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Penjualan Sales">
                                    Penjualan
                                </a>
                                @endcan
                                @can('view_purchases')
                                <a href="{{ route('purchases.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('purchases.*') ? 'text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Pembelian Purchases">
                                    Pembelian
                                </a>
                                @endcan
                                @can('view_weigh_tickets')
                                <a href="{{ route('weigh-tickets.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('weigh-tickets.*') ? 'text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Tiket Timbang Weigh Tickets">
                                    Tiket Timbang
                                </a>
                                @endcan
                                @can('view_transaction_reports')
                                <a href="{{ route('transaction-reports.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('transaction-reports.*') ? 'text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Laporan Transaksi">
                                    Laporan Transaksi
                                </a>
                                @endcan
                            </div>
                        </div>

                        <!-- Logistik -->
                        <div x-data="{ open: {{ Request::is('stock-balances*', 'inventory*', 'materials*', 'categories*', 'price-lists*') ? 'true' : 'false' }} }" class="space-y-1">
                            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-purple-600 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-purple-400 transition-all group text-left focus:outline-none">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600 dark:bg-purple-900/20 dark:text-purple-400">
                                    <x-icons.box class="h-5 w-5" />
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold">Logistik</div>
                                    <div class="text-[10px] text-gray-500 font-normal">Stok, Produk & Harga</div>
                                </div>
                                <x-icons.chevron-right class="h-4 w-4 text-gray-500 transition-transform duration-200" ::class="open ? 'rotate-90' : ''" />
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                                @can('view_stock_balances')
                                <a href="{{ route('stock-balances.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('stock-balances.*') ? 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Saldo Stok Stock Balances">
                                    Saldo Stok
                                </a>
                                @endcan
                                @can('view_inventory')
                                <a href="{{ route('inventory.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('inventory.*') ? 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Mutasi Stok Inventory">
                                    Mutasi Stok
                                </a>
                                @endcan
                                @can('view_products')
                                <a href="{{ route('materials.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('materials.*') ? 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Produk Barang Materials">
                                    Produk / Barang
                                </a>
                                @endcan
                                @can('view_categories')
                                <a href="{{ route('categories.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('categories.*') ? 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Kategori Categories">
                                    Kategori
                                </a>
                                @endcan
                                @can('view_price_lists')
                                <a href="{{ route('price-lists.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('price-lists.*') ? 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Harga Harian Price Lists">
                                    Harga Harian
                                </a>
                                @endcan
                            </div>
                        </div>

                        <!-- Keuangan -->
                        <div x-data="{ open: {{ Request::is('cash-books*', 'expenses*', 'customer-credits*', 'bank-loans*', 'journals*', 'accounts*') ? 'true' : 'false' }} }" class="space-y-1">
                            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-rose-600 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-rose-400 transition-all group text-left focus:outline-none">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600 dark:bg-rose-900/20 dark:text-rose-400">
                                    <x-icons.wallet class="h-5 w-5" />
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold">Keuangan</div>
                                    <div class="text-[10px] text-gray-500 font-normal">Kas, Hutang & Akuntansi</div>
                                </div>
                                <x-icons.chevron-right class="h-4 w-4 text-gray-500 transition-transform duration-200" ::class="open ? 'rotate-90' : ''" />
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                                @can('view_cash_book')
                                <a href="{{ route('cash-books.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('cash-books.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Buku Kas Cash Books">
                                    Buku Kas
                                </a>
                                @endcan
                                @can('view_finance')
                                <a href="{{ route('expenses.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('expenses.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Pengeluaran Expenses">
                                    Pengeluaran
                                </a>
                                @endcan
                                @can('view_customer_credits')
                                <a href="{{ route('customer-credits.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('customer-credits.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Bon Customer Credits">
                                    Bon Customer
                                </a>
                                @endcan
                                @can('view_bank_loans')
                                <a href="{{ route('bank-loans.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('bank-loans.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Pinjaman Bank Loans">
                                    Pinjaman Bank
                                </a>
                                @endcan
                                @can('view_journals')
                                <a href="{{ route('journals.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('journals.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Jurnal Akuntansi Journals">
                                    Jurnal Akuntansi
                                </a>
                                @endcan
                                @can('view_accounts')
                                <a href="{{ route('accounts.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('accounts.*') ? 'text-rose-600 bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Chart of Accounts">
                                    Chart of Accounts
                                </a>
                                @endcan
                            </div>
                        </div>

                        <!-- Laporan -->
                        @can('view_reports')
                        <div x-data="{ open: {{ Request::is('reports*') ? 'true' : 'false' }} }" class="space-y-1">
                            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-teal-600 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-teal-400 transition-all group text-left focus:outline-none">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-50 text-teal-600 dark:bg-teal-900/20 dark:text-teal-400">
                                    <x-icons.file-text class="h-5 w-5" />
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold">Laporan</div>
                                    <div class="text-[10px] text-gray-500 font-normal">Laba Rugi & Neraca</div>
                                </div>
                                <x-icons.chevron-right class="h-4 w-4 text-gray-500 transition-transform duration-200" ::class="open ? 'rotate-90' : ''" />
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                                <a href="{{ route('reports.profit-loss') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('reports.profit-loss') ? 'text-teal-600 bg-teal-50 dark:bg-teal-900/20 dark:text-teal-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Laporan Laba Rugi Profit Loss">
                                    Laporan Laba Rugi
                                </a>
                                <a href="{{ route('reports.balance-sheet') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('reports.balance-sheet') ? 'text-teal-600 bg-teal-50 dark:bg-teal-900/20 dark:text-teal-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Laporan Neraca Balance Sheet">
                                    Laporan Neraca
                                </a>
                            </div>
                        </div>
                        @endcan

                        <!-- Relasi & User -->
                        <div x-data="{ open: {{ Request::is('customers*', 'suppliers*', 'users*', 'user-access*') ? 'true' : 'false' }} }" class="space-y-1">
                            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-cyan-600 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-cyan-400 transition-all group text-left focus:outline-none">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-cyan-50 text-cyan-600 dark:bg-cyan-900/20 dark:text-cyan-400">
                                    <x-icons.users class="h-5 w-5" />
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold">Relasi</div>
                                    <div class="text-[10px] text-gray-500 font-normal">Mitra & Pengguna</div>
                                </div>
                                <x-icons.chevron-right class="h-4 w-4 text-gray-500 transition-transform duration-200" ::class="open ? 'rotate-90' : ''" />
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                                @can('view_partners')
                                <a href="{{ route('customers.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('customers.*') ? 'text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 dark:text-cyan-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Customer Customers Partner">
                                    Customers
                                </a>
                                <a href="{{ route('suppliers.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('suppliers.*') ? 'text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 dark:text-cyan-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Supplier Suppliers Partner">
                                    Suppliers
                                </a>
                                @endcan
                                @can('view_users')
                                <a href="{{ route('users.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('users.*') ? 'text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 dark:text-cyan-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Users Management">
                                    Users Management
                                </a>
                                @endcan
                                @can('manage_user_access')
                                <a href="{{ route('user-access.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('user-access.*') ? 'text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 dark:text-cyan-400' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="User Access">
                                    User Access
                                </a>
                                @endcan
                            </div>
                        </div>

                        <!-- System -->
                        @if(auth()->user()->hasRole('administrator'))
                        <div x-data="{ open: {{ Request::is('data-management*') ? 'true' : 'false' }} }" class="space-y-1">
                            <button @click="open = !open" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-100 dark:hover:bg-gray-800 dark:hover:text-white transition-all group text-left focus:outline-none">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-500">
                                    <x-icons.device-floppy class="h-5 w-5" />
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold">System</div>
                                    <div class="text-[10px] text-gray-500 font-normal">Maintenance & Data</div>
                                </div>
                                <x-icons.chevron-right class="h-4 w-4 text-gray-500 transition-transform duration-200" ::class="open ? 'rotate-90' : ''" />
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="pl-12 pr-2 space-y-1">
                                <a href="{{ route('data-management.index') }}" class="mobile-menu-item block rounded-lg px-2 py-1.5 text-xs font-medium {{ Request::routeIs('data-management.*') ? 'text-gray-900 bg-gray-100 dark:bg-gray-800 dark:text-white' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50 dark:text-gray-500 dark:hover:text-gray-100 dark:hover:bg-gray-800/50' }} transition-colors" data-label="Manajemen Data System">
                                    Manajemen Data
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </header>
        <div class="flex flex-1 items-start">
            @auth
            <aside id="dashboard-sidebar" class="hidden w-64 shrink-0 border-r border-gray-200 bg-white lg:block dark:border-gray-700 dark:bg-gray-900 z-30 sticky top-14 h-[calc(100vh-3.5rem)]">
                <div class="px-4 py-6 h-full">
                    @include('partials.sidebar')
                </div>
            </aside>
            @endauth
            
            <main class="flex-1 w-full min-w-0">
                <div class="py-6">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        @if(session('success'))
                        <div class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            {{ session('success') }}
                        </div>
                        @endif
                        
                        @if(session('error'))
                        <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                            {{ session('error') }}
                        </div>
                        @endif

                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
        <footer class="border-t border-gray-300 bg-white dark:border-gray-300 dark:bg-gray-900">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between px-4 py-4 text-xs text-gray-500 dark:text-gray-500 sm:flex-row sm:px-6 lg:px-8">
                <div>FRN-SIBES</div>
                <div>Copyright &copy; 2026 FRN-SIBES. All rights reserved.</div>
            </div>
        </footer>
    </div>
    <script>
        function toggleMobileMenu() {
            var menu = document.getElementById('mobile-menu');
            if (!menu) return;
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        }

        function initMobileMenuSearch() {
            var input = document.getElementById('mobile-menu-search');
            var container = document.getElementById('mobile-menu-results');
            if (!input || !container) return;
            var items = container.querySelectorAll('.mobile-menu-item');
            if (!items.length) return;

            input.addEventListener('input', function () {
                var q = this.value.toLowerCase().trim();
                
                // If search is empty, reset everything to default state
                if (!q) {
                    items.forEach(item => {
                        item.classList.remove('hidden');
                        item.style.display = '';
                        var parentDropdown = item.closest('[x-data]');
                        if (parentDropdown) {
                            parentDropdown.style.display = '';
                            // Don't force close, let user decide or keep current state
                            // parentDropdown.__x.$data.open = false; 
                        }
                    });
                    
                    // Show all category containers
                    container.querySelectorAll('[x-data]').forEach(el => {
                        el.style.display = '';
                    });
                    return;
                }

                // First pass: Hide all items and categories
                items.forEach(item => {
                    item.classList.add('hidden');
                    item.style.display = 'none';
                });
                container.querySelectorAll('[x-data]').forEach(el => {
                    el.style.display = 'none';
                });

                // Second pass: Show matching items and their parents
                items.forEach(function (item) {
                    var label = (item.dataset.label || item.textContent || '').toLowerCase();
                    
                    if (label.indexOf(q) !== -1) {
                        item.classList.remove('hidden');
                        item.style.display = '';
                        
                        var parentDropdown = item.closest('[x-data]');
                        if (parentDropdown) {
                            parentDropdown.style.display = '';
                            // Force expand the dropdown to show the result
                            if (parentDropdown._x_dataStack) {
                                parentDropdown._x_dataStack[0].open = true;
                            }
                        }
                    }
                });
            });
        }

        function initDesktopMenuSearch() {
            var input = document.getElementById('desktop-menu-search');
            var container = document.getElementById('desktop-menu-results');
            if (!input || !container) return;
            var items = container.querySelectorAll('.desktop-menu-item');
            if (!items.length) return;

            function applyFilter() {
                var q = input.value.toLowerCase().trim();
                var anyVisible = false;
                items.forEach(function (item) {
                    var label = (item.dataset.label || item.textContent || '').toLowerCase();
                    var show = !q || label.indexOf(q) !== -1;
                    if (show) {
                        item.classList.remove('hidden');
                        anyVisible = true;
                    } else {
                        item.classList.add('hidden');
                    }
                });
                if (q && anyVisible) {
                    container.classList.remove('hidden');
                } else {
                    container.classList.add('hidden');
                }
            }

            input.addEventListener('input', applyFilter);
            input.addEventListener('focus', applyFilter);

            document.addEventListener('click', function (e) {
                if (!container.contains(e.target) && e.target !== input) {
                    container.classList.add('hidden');
                }
            });
        }

        function applyTheme(theme) {
            var root = document.documentElement;
            if (theme === 'dark') {
                root.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                root.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
            var toggles = document.querySelectorAll('[data-theme-toggle]');
            toggles.forEach(function(button) {
                button.setAttribute('data-theme-current', theme);
            });
        }

        function initTheme() {
            var stored = localStorage.getItem('theme');
            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            var theme = stored || (prefersDark ? 'dark' : 'light');
            applyTheme(theme);
        }

        function toggleTheme() {
            var isDark = document.documentElement.classList.contains('dark');
            applyTheme(isDark ? 'light' : 'dark');
        }

        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: function(toast) {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        var flashEl = document.getElementById('flash-data');
        if (flashEl) {
            var flashData = {
                success: flashEl.dataset.success || null,
                error: flashEl.dataset.error || null,
                warning: flashEl.dataset.warning || null,
                validationErrors: flashEl.dataset.validationErrors === '1'
            };

            if (flashData.success) {
                Toast.fire({ icon: 'success', title: flashData.success });
            }
            if (flashData.error) {
                Toast.fire({ icon: 'error', title: flashData.error });
            }
            if (flashData.warning) {
                Toast.fire({ icon: 'warning', title: flashData.warning });
            }
            if (flashData.validationErrors) {
                Toast.fire({ icon: 'error', title: 'Terdapat kesalahan pada input data.' });
            }
        }

        initTheme();
        initMobileMenuSearch();
        initDesktopMenuSearch();
        
        // Ensure search is initialized after DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                initDesktopMenuSearch();
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
