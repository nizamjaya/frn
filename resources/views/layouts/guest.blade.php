<!DOCTYPE html>
<html lang="en" class="bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FRN')</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4">
        <div class="mb-4 flex w-full max-w-md justify-end">
            <button type="button"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    aria-label="Toggle theme"
                    title="Ganti mode terang/gelap"
                    data-theme-toggle
                    onclick="toggleTheme()">
                <x-icons.moon class="h-4 w-4 block dark:hidden" />
                <x-icons.sun class="h-4 w-4 hidden dark:block" />
            </button>
        </div>
        @yield('content')
    </div>
    <script>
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
