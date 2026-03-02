@extends('layouts.guest')
@section('title','Login')
@section('content')
    <div class="w-full max-w-md space-y-6">
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg border border-emerald-500 bg-slate-950 text-[10px] font-extrabold tracking-[0.3em] text-white uppercase shadow-sm shadow-emerald-500/30 dark:border-emerald-400 dark:bg-slate-50 dark:text-slate-900 dark:shadow-emerald-400/20">
                    FRN
                </div>
                <div class="flex flex-col items-start leading-tight">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.26em] text-slate-900 dark:text-slate-100">
                        FRN GROUP
                    </span>
                    <span class="text-[10px] font-medium text-slate-500 dark:text-slate-400">
                        SIBES - Login Staff
                    </span>
                </div>
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/80">
            <div class="mb-5 space-y-1 text-center">
                <h1 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                    Masuk ke Akun Anda
                </h1>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Gunakan email dan password yang terdaftar di sistem.
                </p>
            </div>
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4" autocomplete="off" novalidate>
                @csrf
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-medium text-slate-700 dark:text-slate-200">
                        Email
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 shadow-sm outline-none ring-0 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/60 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/60"
                        placeholder="nama@perusahaan.com">
                    @error('email')
                    <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-medium text-slate-700 dark:text-slate-200">
                        Password
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 shadow-sm outline-none ring-0 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/60 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-emerald-400 dark:focus:ring-emerald-400/60"
                        placeholder="Masukkan password">
                    @error('password')
                    <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-[11px] text-slate-600 dark:text-slate-300">
                    <label class="inline-flex items-center gap-2">
                        <input
                            type="checkbox"
                            name="remember"
                            class="h-3.5 w-3.5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 dark:border-slate-600 dark:bg-slate-900">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-emerald-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-100 dark:focus-visible:ring-offset-slate-950">
                    <span>Masuk</span>
                </button>
            </form>
        </div>

        <div class="text-center text-[11px] text-slate-500 dark:text-slate-500">
            &copy; {{ date('Y') }} FRN - SIBES. Semua hak dilindungi.
        </div>
    </div>
@endsection
