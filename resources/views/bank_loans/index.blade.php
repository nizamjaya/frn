@extends('layouts.app')
@section('title','Pinjaman Bank')
@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                    Pinjaman Bank
                </h2>
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                                Beranda
                            </a>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <x-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Pinjaman Bank</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Filter & Actions -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-4 sm:p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cari</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <x-icon name="search" class="h-4 w-4 text-gray-400" />
                            </div>
                            <input type="text" name="q" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 pl-10 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ $q }}" placeholder="No pinjaman atau nama bank">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select name="status" class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">Semua</option>
                            <option value="belum_lunas" @selected($status==='belum_lunas')>Belum Lunas</option>
                            <option value="lunas" @selected($status==='lunas')>Lunas</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-end gap-2 mt-auto">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                            <x-icon name="filter" class="w-4 h-4 mr-2" />
                            <span class="hidden sm:inline">Terapkan</span>
                        </button>
                        <a href="{{ route('bank-loans.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-sm">
                            <x-icon name="plus" class="w-4 h-4 mr-2" />
                            <span class="hidden sm:inline">Tambah</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">No Pinjaman</th>
                            <th scope="col" class="px-6 py-3">Bank</th>
                            <th scope="col" class="px-6 py-3">Total Pinjaman</th>
                            <th scope="col" class="px-6 py-3">Terbayar</th>
                            <th scope="col" class="px-6 py-3">Sisa Hutang</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($loans as $l)
                            @php
                                $disbursed = $l->transactions->where('type', 'disbursement')->sum('amount');
                                $repaid = $l->transactions->where('type', 'repayment')->sum('amount');
                                $outstanding = $disbursed - $repaid;

                                // Try to get time from disbursement transaction first
                                $disbursementTx = $l->transactions->where('type', 'disbursement')->first();
                                $displayDate = $disbursementTx ? $disbursementTx->transaction_date : $l->disbursement_date;

                                if ($l->status === 'closed') {
                                    $statusLabel = 'Closed';
                                    $statusClass = 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
                                } elseif ($outstanding <= 0 && $disbursed > 0) {
                                    $statusLabel = 'Lunas';
                                    $statusClass = 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300';
                                } else {
                                    $statusLabel = 'Belum Lunas';
                                    $statusClass = 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300';
                                }
                            @endphp
                            <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $l->loan_no }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                        {{ \Carbon\Carbon::parse($displayDate)->format('d/m/Y') }}
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-300 ml-1" title="Waktu Denpasar Barat, Bali">
                                            {{ \Carbon\Carbon::parse($displayDate)->format('H:i') }} WITA
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                    {{ $l->bank_name }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                    Rp {{ number_format($l->principal_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 font-medium text-green-600 dark:text-green-400">
                                    Rp {{ number_format($repaid, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 font-medium text-red-600 dark:text-red-400">
                                    Rp {{ number_format($outstanding, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('bank-loans.print', $l) }}" target="_blank" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 transition-colors" title="Cetak Struk Pembayaran">
                                            <x-icon name="printer" class="w-5 h-5" />
                                        </a>
                                        <a href="{{ route('bank-loans.pdf', $l) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 transition-colors" title="Download PDF">
                                            <x-icon name="file-type-pdf" class="w-5 h-5" />
                                        </a>
                                        <a href="{{ route('bank-loans.show', $l) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 transition-colors" title="Detail">
                                            <x-icon name="eye" class="w-5 h-5" />
                                        </a>
                                        
                                        @if($repaid > 0 || $l->status === 'closed')
                                            <span class="text-gray-400 dark:text-gray-600 cursor-not-allowed" title="Locked">
                                                <x-icon name="lock" class="w-5 h-5" />
                                            </span>
                                        @else
                                            @can('edit_bank_loans')
                                            <a href="{{ route('bank-loans.edit', $l) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors" title="Edit">
                                                <x-icon name="edit" class="w-5 h-5" />
                                            </a>
                                            @endcan
                                            @can('delete_bank_loans')
                                                <form action="{{ route('bank-loans.destroy', $l) }}" method="POST" class="inline-block delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors btn-delete" data-loan-no="{{ $l->loan_no }}" title="Hapus">
                                                        <x-icon name="trash" class="w-5 h-5" />
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <x-icon name="database-off" class="w-12 h-12 mb-3 text-gray-300 dark:text-gray-600" />
                                        <p>Belum ada data pinjaman bank.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            @if($loans->hasPages())
                <div class="bg-white dark:bg-gray-800 px-4 py-3 border-t border-gray-200 dark:border-gray-700 sm:px-6">
                    {{ $loans->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                const loanNo = this.dataset.loanNo;
                
                Swal.fire({
                    title: 'Hapus Pinjaman?',
                    text: `Anda akan menghapus data pinjaman ${loanNo}. Tindakan ini tidak dapat dibatalkan dan akan menghapus semua laporan terkait (Cash Book, Jurnal).`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'dark:bg-gray-800 dark:text-white',
                        title: 'dark:text-white',
                        htmlContainer: 'dark:text-gray-300'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endpush
