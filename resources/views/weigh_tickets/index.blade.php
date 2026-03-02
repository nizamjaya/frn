@extends('layouts.app')

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                Daftar Tiket Timbangan
            </h2>
            <ol class="mt-1 flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-slate-700 dark:hover:text-slate-300 transition-colors">Beranda</a>
                </li>
                <li class="text-slate-400 dark:text-slate-600">/</li>
                <li class="font-medium text-slate-900 dark:text-slate-100">Tiket Timbangan</li>
            </ol>
        </div>
        <div class="flex gap-2">
            @if(!auth()->user()->hasRole('owner'))
            <button onclick="toggleModal('modal-withdraw')" class="inline-flex items-center gap-2 rounded-lg bg-yellow-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-yellow-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-500 transition-colors">
                <x-icon name="cash" class="h-4 w-4" />
                <span class="hidden sm:inline">Tarik Dana</span>
            </button>
            <a href="{{ route('weigh-tickets.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-colors">
                <x-icon name="plus" class="h-4 w-4" />
                <span class="hidden sm:inline">Tambah Tiket</span>
                <span class="sm:hidden">Baru</span>
            </a>
            @endif
            <a href="{{ route('weigh-tickets.export-savings-report') }}" class="inline-flex items-center gap-2 rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-600 transition-colors">
                <x-icon name="file-type-pdf" class="h-4 w-4" />
                <span class="hidden sm:inline">Laporan Celengan</span>
                <span class="sm:hidden">Laporan</span>
            </a>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Tiket Hari Ini</div>
                <div class="p-2 bg-slate-100 dark:bg-slate-800 rounded-lg">
                    <x-icon name="ticket" class="h-5 w-5 text-slate-600 dark:text-slate-300" />
                </div>
            </div>
            <div class="mt-2 text-3xl font-bold text-slate-900 dark:text-slate-100">
                {{ $todayTickets ?? 0 }}
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Netto Masuk (Hari Ini)</div>
                <div class="p-2 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg">
                    <x-icon name="arrow-down-left" class="h-5 w-5 text-emerald-600 dark:text-emerald-400" />
                </div>
            </div>
            <div class="mt-2 text-3xl font-bold text-emerald-600 dark:text-emerald-400">
                {{ number_format($todayNettoIn ?? 0, 0, ',', '.') }} <span class="text-sm font-normal text-slate-500">kg</span>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Netto Keluar (Hari Ini)</div>
                <div class="p-2 bg-red-100 dark:bg-red-900/30 rounded-lg">
                    <x-icon name="arrow-up-right" class="h-5 w-5 text-red-600 dark:text-red-400" />
                </div>
            </div>
            <div class="mt-2 text-3xl font-bold text-red-600 dark:text-red-400">
                {{ number_format($todayNettoOut ?? 0, 0, ',', '.') }} <span class="text-sm font-normal text-slate-500">kg</span>
            </div>
        </div>
        
        {{-- Total Saldo Timbangan (Total Deposit) --}}
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Saldo Timbangan</div>
                <div class="p-2 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg">
                    <x-icon name="piggy-bank" class="h-5 w-5 text-emerald-600 dark:text-emerald-400" />
                </div>
            </div>
            <div class="mt-2 text-3xl font-bold text-emerald-600 dark:text-emerald-400">
                Rp {{ number_format($totalSavingsIn ?? 0, 0, ',', '.') }}
            </div>
        </div>

        {{-- Total Penarikan Saldo Timbangan --}}
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Penarikan</div>
                <div class="p-2 bg-amber-100 dark:bg-amber-900/30 rounded-lg">
                    <x-icon name="cash" class="h-5 w-5 text-amber-600 dark:text-amber-400" />
                </div>
            </div>
            <div class="mt-2 text-3xl font-bold text-amber-600 dark:text-amber-400">
                Rp {{ number_format($totalSavingsOut ?? 0, 0, ',', '.') }}
            </div>
        </div>

        {{-- Sisa Saldo Timbangan --}}
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Sisa Saldo Timbangan</div>
                <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                    <x-icon name="wallet" class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                </div>
            </div>
            <div class="mt-2 text-3xl font-bold text-blue-600 dark:text-blue-400">
                Rp {{ number_format($currentBalance ?? 0, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Filter Section --}}
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
        <form action="{{ route('weigh-tickets.index') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-700 dark:text-slate-300">Tanggal Mulai</label>
                    <input type="date" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" 
                        name="start_date" 
                        value="{{ request('start_date', date('Y-m-d')) }}">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-700 dark:text-slate-300">Tanggal Akhir</label>
                    <input type="date" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" 
                        name="end_date" 
                        value="{{ request('end_date', date('Y-m-d')) }}">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-700 dark:text-slate-300">Arah</label>
                    <select class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" name="direction">
                        <option value="">Semua</option>
                        <option value="IN" {{ request('direction') == 'IN' ? 'selected' : '' }}>Masuk (IN)</option>
                        <option value="OUT" {{ request('direction') == 'OUT' ? 'selected' : '' }}>Keluar (OUT)</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-slate-200 transition-colors">
                        <x-icon name="filter" class="h-4 w-4" />
                        Filter
                    </button>
                    <a href="{{ route('weigh-tickets.index') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 transition-colors">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Section --}}
    <div class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3">Tanggal & Waktu</th>
                        <th class="px-4 py-3">No. Tiket</th>
                        <th class="px-4 py-3">Arah</th>
                        <th class="px-4 py-3">Kendaraan</th>
                        <th class="px-4 py-3">Supir</th>
                        <th class="px-4 py-3">Pihak Terkait</th>
                        <th class="px-4 py-3">Muatan</th>
                        <th class="px-4 py-3 text-right">Berat Bersih</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700 bg-white dark:bg-slate-900">
                    @forelse($tickets as $ticket)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900 dark:text-slate-100">{{ $ticket->created_at->format('d/m/Y') }}</div>
                            <div class="text-xs text-slate-500">{{ $ticket->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('weigh-tickets.show', $ticket) }}" class="font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400">
                                {{ $ticket->ticket_number }}
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            @if($ticket->direction == 'IN')
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
                                    <x-icon name="arrow-down-left" class="h-3 w-3" />
                                    MASUK
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                    <x-icon name="arrow-up-right" class="h-3 w-3" />
                                    KELUAR
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium text-slate-900 dark:text-slate-100">
                            {{ $ticket->vehicle_number }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $ticket->driver_name }}
                        </td>
                        <td class="px-4 py-3">
                            @if($ticket->direction == 'IN')
                                {{ $ticket->supplier->name ?? '-' }}
                            @else
                                {{ $ticket->customer->name ?? '-' }}
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            {{ $ticket->material->name ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-slate-900 dark:text-slate-100">
                            {{ number_format($ticket->net_weight, 0, ',', '.') }} kg
                        </td>
                        <td class="px-4 py-3">
                            @if($ticket->status == 'paid')
                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900/30 dark:text-green-400">Lunas</span>
                            @elseif($ticket->status == 'completed')
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">Selesai</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('weigh-tickets.show', $ticket) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 transition-colors" title="Detail">
                                    <x-icon name="eye" class="h-4 w-4" />
                                </a>
                                @if($ticket->status != 'paid' && (auth()->user()->hasRole('administrator') || auth()->user()->hasRole('gudang') || auth()->user()->hasRole('kasir')))
                                    <a href="{{ route('weigh-tickets.edit', $ticket) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 transition-colors" title="Edit">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </a>
                                    
                                    @if(auth()->user()->hasRole('administrator'))
                                        <form action="{{ route('weigh-tickets.destroy', $ticket) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus tiket ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white p-1.5 text-red-600 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-200 focus:ring-offset-2 dark:border-red-900/30 dark:bg-slate-800 dark:text-red-400 dark:hover:bg-red-900/20 transition-colors" title="Hapus">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <x-icon name="scale" class="h-10 w-10 text-slate-300 dark:text-slate-600" />
                                <p class="font-medium">Tidak ada data tiket</p>
                                <p class="text-xs">Belum ada tiket timbangan yang dibuat sesuai filter ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- @if($tickets->hasPages())
        <div class="border-t border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-800/50">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-slate-600 dark:text-slate-300">
                    Menampilkan {{ $tickets->firstItem() }} hingga {{ $tickets->lastItem() }} dari {{ $tickets->total() }} tiket
                </div>
                 {{ $tickets->withQueryString()->links('vendor.pagination.tailwind') }}
            </div>
        </div>
        @endif -->
         @if($tickets->hasPages())
            <div class="bg-white dark:bg-gray-800 px-4 py-3 border-t border-gray-200 dark:border-gray-700 sm:px-6">
                {{ $tickets->links('vendor.pagination.tailwind') }}
            </div>
            @endif
    </div>
</div>

{{-- Modal Tarik Dana (Custom Tailwind Implementation) --}}
<div id="modal-withdraw" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" onclick="toggleModal('modal-withdraw')"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            {{-- Modal Panel --}}
            <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                <form action="{{ route('weigh-tickets.withdraw') }}" method="POST">
                    @csrf
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 dark:bg-slate-900">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-yellow-100 sm:mx-0 sm:h-10 sm:w-10 dark:bg-yellow-900/30">
                                <x-icon name="cash" class="h-6 w-6 text-yellow-600 dark:text-yellow-400" />
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-base font-semibold leading-6 text-slate-900 dark:text-slate-100" id="modal-title">Tarik Dana Timbangan</h3>
                                <div class="mt-4 space-y-4">
                                    <div class="space-y-1">
                                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal & Jam Penarikan (WITA)</label>
                                        <input type="datetime-local" name="withdraw_date" value="{{ now()->format('Y-m-d\TH:i') }}" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" required>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Waktu Bali (WITA): {{ now()->format('d/m/Y H:i') }}</p>
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Jumlah Penarikan</label>
                                        <div class="relative">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                <span class="text-slate-500 sm:text-sm">Rp</span>
                                            </div>
                                            <input type="number" name="amount" class="block w-full rounded-lg border-slate-200 bg-slate-50 pl-10 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" placeholder="0" required>
                                        </div>
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tujuan Dana</label>
                                        <select name="account_id" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" required>
                                            <option value="">Pilih akun tujuan</option>
                                            @foreach($accounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->code }} - {{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Keterangan</label>
                                        <textarea name="notes" rows="3" class="block w-full rounded-lg border-slate-200 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" placeholder="Keterangan penarikan..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 dark:bg-slate-800/50">
                        <button type="submit" class="inline-flex w-full justify-center rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 sm:ml-3 sm:w-auto">Simpan</button>
                        <button type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700 dark:hover:bg-slate-700" onclick="toggleModal('modal-withdraw')">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            } else {
                modal.classList.add('hidden');
                document.body.style.overflow = ''; // Restore scrolling
            }
        }
    }
</script>
@endsection
