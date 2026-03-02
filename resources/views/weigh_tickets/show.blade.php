@extends('layouts.app')

@section('title', 'Detail Tiket Timbangan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Detail Tiket Timbangan</h1>
            <div class="text-sm text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Beranda</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('weigh-tickets.index') }}" class="hover:text-blue-600 transition-colors">Tiket Timbangan</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-800 dark:text-slate-200">#{{ $ticket->ticket_no }}</span>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('weigh-tickets.print', $ticket) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm shadow-purple-500/30">
                <x-icon name="printer" class="w-4 h-4 mr-2" />
                Cetak Tiket
            </a>

            @if(!in_array($ticket->status, ['partial','paid']))
                <a href="{{ route('weigh-tickets.edit', $ticket) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
                    <x-icon name="pencil" class="w-4 h-4 mr-2 text-blue-500" />
                    Edit
                </a>

                <form action="{{ route('weigh-tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Hapus tiket ini?')" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/40 transition-colors shadow-sm">
                        <x-icon name="trash" class="w-4 h-4 mr-2" />
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">No Tiket</label>
                            <div class="mt-1 text-base font-bold text-slate-800 dark:text-white">{{ $ticket->ticket_no }}</div>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal</label>
                            <div class="mt-1 text-base text-slate-800 dark:text-white">
                                {{ $ticket->ticket_date->format('d/m/Y H:i') }}
                            </div>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Arah</label>
                            <div class="mt-1">
                                @if($ticket->direction === 'IN')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                                        <x-icon name="arrow-down-left" class="w-3 h-3 mr-1" />
                                        Masuk (IN)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300">
                                        <x-icon name="arrow-up-right" class="w-3 h-3 mr-1" />
                                        Keluar (OUT)
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Material</label>
                            <div class="mt-1 text-base font-medium text-slate-800 dark:text-white">{{ optional($ticket->material)->name ?? '-' }}</div>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                @if($ticket->direction === 'IN') Supplier @else Customer @endif
                            </label>
                            <div class="mt-1 text-base font-medium text-slate-800 dark:text-white">
                                @if($ticket->direction === 'IN')
                                    {{ optional($ticket->supplier)->name }}
                                @else
                                    {{ optional($ticket->customer)->name }}
                                @endif
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Gudang</label>
                            <div class="mt-1 text-base text-slate-800 dark:text-white">{{ optional($ticket->warehouse)->name }}</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Kendaraan</label>
                            <div class="mt-1 text-base font-bold text-slate-800 dark:text-white">{{ $ticket->vehicle_no }}</div>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Supir</label>
                            <div class="mt-1 text-base text-slate-800 dark:text-white">{{ $ticket->driver_name }}</div>
                        </div>
                        
                        <!-- Weight Info Box -->
                        <div class="sm:col-span-2 bg-slate-50 dark:bg-slate-900/50 rounded-lg p-4 border border-slate-200 dark:border-slate-700">
                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Bruto</label>
                                    <div class="mt-1 text-lg font-mono font-semibold text-slate-700 dark:text-slate-300">
                                        {{ number_format($ticket->gross_weight, 2, ',', '.') }}
                                        <span class="text-xs text-slate-500 font-sans">kg</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tara</label>
                                    <div class="mt-1 text-lg font-mono font-semibold text-slate-700 dark:text-slate-300">
                                        {{ number_format($ticket->tare_weight, 2, ',', '.') }}
                                        <span class="text-xs text-slate-500 font-sans">kg</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Netto</label>
                                    <div class="mt-1 text-xl font-mono font-bold text-blue-600 dark:text-blue-400">
                                        {{ number_format($ticket->net_weight, 2, ',', '.') }}
                                        <span class="text-xs text-slate-500 font-sans text-blue-600/70">kg</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Biaya Timbangan</label>
                            <div class="mt-1 text-base font-bold text-slate-800 dark:text-white">Rp {{ number_format($ticket->weigh_fee, 0, ',', '.') }}</div>
                        </div>
                        
                        <div>
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</label>
                            <div class="mt-1">
                                @if(in_array($ticket->status, ['paid', 'completed']))
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">Lunas</span>
                                @elseif($ticket->status == 'partial')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">Dibayar Sebagian</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300">Draft</span>
                                @endif
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Keterangan</label>
                            <div class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $ticket->notes ?: '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
