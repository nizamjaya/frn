@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                Detail User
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
                            <a href="{{ route('users.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2 dark:text-gray-400 dark:hover:text-white">Users</a>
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
        <div class="mt-4 md:mt-0 flex space-x-3">
            <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <x-icon name="arrow-left" class="w-4 h-4 mr-2" />
                Kembali
            </a>
            <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 transition ease-in-out duration-150">
                <x-icon name="edit" class="w-4 h-4 mr-2" />
                Edit User
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden h-full">
                <div class="p-6 text-center">
                    <div class="relative inline-block">
                        @if($user->avatar_path)
                            <img src="{{ asset($user->avatar_path) }}" alt="{{ $user->name }}" class="w-32 h-32 rounded-full object-cover mx-auto ring-4 ring-gray-100 dark:ring-gray-700 shadow-lg">
                        @else
                            <div class="w-32 h-32 rounded-full bg-slate-900 text-white flex items-center justify-center text-4xl font-bold mx-auto ring-4 ring-gray-100 dark:ring-gray-700 shadow-lg dark:bg-slate-100 dark:text-slate-900">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="absolute bottom-2 right-2 block h-4 w-4 rounded-full bg-green-400 ring-2 ring-white dark:ring-gray-800" title="Active"></span>
                    </div>
                    
                    <h3 class="mt-4 text-xl font-bold text-gray-900 dark:text-gray-100">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                    
                    @if($user->tagline)
                        <div class="mt-4 px-4 py-2 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <p class="text-sm italic text-gray-600 dark:text-gray-300">"{{ $user->tagline }}"</p>
                        </div>
                    @endif

                    <div class="mt-6 flex flex-wrap justify-center gap-2">
                        @foreach($user->roles as $role)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                <x-icon name="shield-check" class="w-3 h-3 mr-1" />
                                {{ $role->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
                <div class="border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/30 px-6 py-3">
                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400">
                        <span>Bergabung</span>
                        <span class="font-medium text-gray-900 dark:text-gray-200">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Card -->
        <div class="col-span-1 md:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden h-full">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                        Informasi Lengkap
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                        Detail informasi akun pengguna.
                    </p>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 flex items-center">
                                <x-icon name="user" class="w-4 h-4 mr-2 text-gray-400" />
                                Nama Lengkap
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">
                                {{ $user->name }}
                            </dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 flex items-center">
                                <x-icon name="mail" class="w-4 h-4 mr-2 text-gray-400" />
                                Alamat Email
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">
                                {{ $user->email }}
                            </dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 flex items-center">
                                <x-icon name="calendar" class="w-4 h-4 mr-2 text-gray-400" />
                                Tanggal Terdaftar
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">
                                {{ $user->created_at->isoFormat('D MMMM Y') }}
                            </dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 flex items-center">
                                <x-icon name="clock" class="w-4 h-4 mr-2 text-gray-400" />
                                Terakhir Diperbarui
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">
                                {{ $user->updated_at->diffForHumans() }}
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">
                                Role & Hak Akses
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                                    @if($user->roles->count() > 0)
                                        <ul class="list-disc pl-5 space-y-1">
                                            @foreach($user->roles as $role)
                                                <li>
                                                    <span class="font-medium">{{ $role->name }}</span>
                                                    <!-- Optional: List permissions for this role if needed -->
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-gray-500 dark:text-gray-400 italic">Tidak ada role yang ditetapkan.</p>
                                    @endif
                                </div>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
