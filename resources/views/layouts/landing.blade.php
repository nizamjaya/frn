<!DOCTYPE html>
<html lang="id" class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta Tags -->
    <title>@yield('title', 'FRN - Jual Beli Besi Tua & Barang Bekas Terpercaya Bali')</title>
    <meta name="description" content="@yield('description', 'Fathur Romy Nizam Jaya Group (FRN) menerima jual beli besi tua, tembaga, aluminium, dan barang bekas elektronik dengan harga tertinggi di Bali. Layanan jemput barang dan timbangan jujur.')">
    <meta name="keywords" content="@yield('keywords', 'besi tua bali, jual beli besi tua, rongsokan denpasar, barang bekas bali, daur ulang logam, tembaga, aluminium, frn group')">
    <meta name="author" content="FRN Group">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'FRN - Jual Beli Besi Tua & Barang Bekas Terpercaya Bali')">
    <meta property="og:description" content="@yield('description', 'Fathur Romy Nizam Jaya Group (FRN) menerima jual beli besi tua, tembaga, aluminium, dan barang bekas elektronik dengan harga tertinggi di Bali.')">
    <meta property="og:image" content="{{ asset('gambar.jpeg') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'FRN - Jual Beli Besi Tua & Barang Bekas Terpercaya Bali')">
    <meta property="twitter:description" content="@yield('description', 'Fathur Romy Nizam Jaya Group (FRN) menerima jual beli besi tua, tembaga, aluminium, dan barang bekas elektronik dengan harga tertinggi di Bali.')">
    <meta property="twitter:image" content="{{ asset('gambar.jpeg') }}">

    <!-- Theme Color for Mobile -->
    <meta name="theme-color" content="#0f172a" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">

    <!-- Canonical -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
    <header class="fixed inset-x-0 top-0 z-40 border-b border-slate-200 bg-white/70 backdrop-blur dark:border-slate-800 dark:bg-slate-900/80">
        <div class="mx-auto flex h-14 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="group flex items-center gap-3">
                    <div class="relative flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl bg-slate-900 text-white shadow-lg ring-1 ring-slate-200 transition-all duration-300 group-hover:bg-emerald-600 group-hover:ring-emerald-400 dark:bg-slate-50 dark:text-slate-900 dark:ring-slate-700 dark:group-hover:bg-emerald-400 dark:group-hover:text-white">
                        <span class="font-black text-sm tracking-tighter transform group-hover:scale-110 transition-transform duration-300">FRN</span>
                        <div class="absolute inset-0 bg-gradient-to-tr from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-lg font-black tracking-tight leading-none text-slate-900 transition-colors duration-300 group-hover:text-emerald-600 dark:text-slate-100 dark:group-hover:text-emerald-400">
                            FRN GROUP
                        </span>
                        <span class="text-[9px] font-bold uppercase tracking-widest text-slate-500 transition-colors duration-300 group-hover:text-slate-600 dark:text-slate-400 dark:group-hover:text-slate-300">
                            Scrap &amp; Recycle
                        </span>
                    </div>
                </a>
            </div>
            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-700 dark:text-slate-200 md:flex">
                <a href="#beranda" class="inline-flex items-center gap-1.5 text-slate-700 hover:text-slate-900 dark:text-slate-200 dark:hover:text-white">
                    <x-icons.home class="h-4 w-4" />
                    <span>Beranda</span>
                </a>
                <a href="#tentang" class="inline-flex items-center gap-1.5 text-slate-700 hover:text-slate-900 dark:text-slate-200 dark:hover:text-white">
                    <x-icons.map-pin class="h-4 w-4" />
                    <span>Profil Perusahaan</span>
                </a>
                <a href="#produk" class="inline-flex items-center gap-1.5 text-slate-700 hover:text-slate-900 dark:text-slate-200 dark:hover:text-white">
                    <x-icons.box class="h-4 w-4" />
                    <span>Daftar Produk</span>
                </a>
                <a href="#keunggulan" class="inline-flex items-center gap-1.5 text-slate-700 hover:text-slate-900 dark:text-slate-200 dark:hover:text-white">
                    <x-icons.check class="h-4 w-4" />
                    <span>Keunggulan</span>
                </a>
                <a href="#kontak" class="inline-flex items-center gap-1.5 text-slate-700 hover:text-slate-900 dark:text-slate-200 dark:hover:text-white">
                    <x-icons.phone class="h-4 w-4" />
                    <span>Hubungi Kami</span>
                </a>
            </nav>
            <div class="flex items-center gap-3">
                <button type="button"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                        aria-label="Toggle theme"
                        title="Ganti mode terang/gelap"
                        data-theme-toggle
                        onclick="toggleTheme()">
                    <x-icons.moon class="h-4 w-4 block dark:hidden" />
                    <x-icons.sun class="h-4 w-4 hidden dark:block" />
                </button>
                @auth
                <a href="{{ route('dashboard') }}" class="hidden items-center rounded-md bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-slate-700 sm:inline-flex">
                    Dashboard
                </a>
                @else
                <a href="{{ route('login') }}" class="hidden items-center gap-2 rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-slate-400 hover:text-slate-900 dark:border-slate-600 dark:text-slate-100 dark:hover:border-slate-400 dark:hover:text-white sm:inline-flex">
                    <x-icons.logout class="h-4 w-4" />
                    <span>Masuk</span>
                </a>
                @endauth
                <button type="button"
                        class="inline-flex items-center justify-center rounded-md p-1.5 text-slate-600 hover:bg-slate-100 md:hidden"
                        aria-label="Toggle navigation"
                        onclick="toggleLandingMenu()">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>
        <div id="landing-mobile-menu" class="border-t border-slate-200 bg-white/95 backdrop-blur md:hidden hidden dark:border-slate-800 dark:bg-slate-900/95">
            <div class="mx-auto max-w-6xl px-4 py-3 text-sm text-slate-700 dark:text-slate-200">
                <div class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">
                    Navigasi
                </div>
                <div class="space-y-1.5">
                    <a href="#beranda" class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-slate-100 hover:text-slate-900 dark:hover:bg-slate-800 dark:hover:text-white">
                        <span class="inline-flex items-center gap-2">
                            <x-icons.home class="h-4 w-4" />
                            <span>Beranda</span>
                        </span>
                        <span class="text-[10px] text-slate-400 dark:text-slate-500">Awal</span>
                    </a>
                    <a href="#tentang" class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-slate-100 hover:text-slate-900 dark:hover:bg-slate-800 dark:hover:text-white">
                        <span class="inline-flex items-center gap-2">
                            <x-icons.map-pin class="h-4 w-4" />
                            <span>Profil Perusahaan</span>
                        </span>
                        <span class="text-[10px] text-slate-400 dark:text-slate-500">Tentang</span>
                    </a>
                    <a href="#produk" class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-slate-100 hover:text-slate-900 dark:hover:bg-slate-800 dark:hover:text-white">
                        <span class="inline-flex items-center gap-2">
                            <x-icons.box class="h-4 w-4" />
                            <span>Daftar Produk</span>
                        </span>
                        <span class="text-[10px] text-slate-400 dark:text-slate-500">Harga</span>
                    </a>
                    <a href="#keunggulan" class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-slate-100 hover:text-slate-900 dark:hover:bg-slate-800 dark:hover:text-white">
                        <span class="inline-flex items-center gap-2">
                            <x-icons.check class="h-4 w-4" />
                            <span>Keunggulan</span>
                        </span>
                        <span class="text-[10px] text-slate-400 dark:text-slate-500">Alasan</span>
                    </a>
                    <a href="#kontak" class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-slate-100 hover:text-slate-900 dark:hover:bg-slate-800 dark:hover:text-white">
                        <span class="inline-flex items-center gap-2">
                            <x-icons.phone class="h-4 w-4" />
                            <span>Hubungi Kami</span>
                        </span>
                        <span class="text-[10px] text-slate-400 dark:text-slate-500">Kontak</span>
                    </a>
                </div>
                <div class="mt-3 border-t border-slate-100 pt-3 dark:border-slate-800">
                    @auth
                    <a href="{{ route('dashboard') }}" class="flex items-center justify-center gap-2 rounded-md bg-slate-900 px-3 py-1.5 text-center text-xs font-semibold text-white shadow-sm hover:bg-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700">
                        <x-icons.home class="h-4 w-4" />
                        <span>Dashboard</span>
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 rounded-md border border-slate-300 px-3 py-1.5 text-center text-xs font-semibold text-slate-700 hover:border-slate-400 hover:text-slate-900 dark:border-slate-600 dark:text-slate-200 dark:hover:border-slate-400">
                        <x-icons.logout class="h-4 w-4" />
                        <span>Masuk</span>
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>
    <div class="pt-14">
        @yield('content')
        <footer class="bg-slate-900 pt-10 pb-6 text-slate-300 dark:bg-slate-950 dark:text-slate-300">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-8 text-center text-sm md:grid-cols-3 md:text-left">
                    <div>
                        <h3 class="mb-3 text-base font-semibold text-white">FATHUR ROMY NIZAM JAYA GROUP</h3>
                        <p class="text-slate-400">
                            Partner terpercaya dalam jual beli besi tua dan logam daur ulang. Kami berkomitmen memberikan harga terbaik dan pelayanan transparan untuk kebaikan bersama.
                        </p>
                    </div>
                    <div>
                        <h3 class="mb-3 text-base font-semibold text-white">Tautan Cepat</h3>
                        <div class="space-y-1.5">
                            <a href="#beranda" class="block text-slate-400 hover:text-white">Beranda</a>
                            <a href="#produk" class="block text-slate-400 hover:text-white">Cek Harga Logam</a>
                            <a href="#kontak" class="block text-slate-400 hover:text-white">Lokasi Kami</a>
                            <a href="{{ route('login') }}" class="block text-slate-400 hover:text-white">Login Staff</a>
                        </div>
                    </div>
                    <div>
                        <h3 class="mb-3 text-base font-semibold text-white">Hubungi Kami</h3>
                        <p class="mb-1 text-slate-400">Telp: 081338640021</p>
                        <p class="mb-1 text-slate-400">WhatsApp: 081936038183</p>
                        <p class="text-slate-400">
                            Jl. Pura Demak No. 99 Batannyuh (Denpasar Barat, Bali)
                        </p>
                    </div>
                </div>
                <div class="mt-6 border-t border-slate-800 pt-3 text-center text-xs text-slate-500">
                    Copyright &copy; 2026 FATHUR ROMY NIZAM JAYA GROUP. All rights reserved.
                </div>
            </div>
        </footer>
    </div>
    <script>
        function toggleLandingMenu() {
            var menu = document.getElementById('landing-mobile-menu');
            if (!menu) return;
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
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

        initTheme();
    </script>
</body>
</html>
