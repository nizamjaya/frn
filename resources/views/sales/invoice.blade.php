<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice #{{ $sale->number }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            body { 
                background: white; 
                -webkit-print-color-adjust: exact;
            }
            .no-print { display: none; }
            @page {
                margin: 0;
                size: auto;
            }
        }
    </style>
</head>
<body class="bg-slate-100 dark:bg-slate-900 min-h-screen py-8 print:bg-white print:py-0 text-slate-800 dark:text-slate-200 font-sans antialiased flex flex-col items-center">
    @php
        $paidAmount = $sale->payments->sum('amount');
        $deductionsAmount = \App\Models\SalePaymentDeduction::whereHas('salePayment', function($q) use ($sale) {
            $q->where('sale_id', $sale->id);
        })->sum('amount');
        
        $totalPaid = $paidAmount + $deductionsAmount;
        $remaining = max(0, $sale->total_amount - $totalPaid);
    @endphp

    <div id="invoice-container" class="w-full md:w-[210mm] min-h-[297mm] mx-auto bg-white dark:bg-slate-800 shadow-xl rounded-none md:rounded-xl overflow-hidden print:shadow-none print:rounded-none print:w-full print:min-h-0 relative transition-transform duration-300 origin-top">
        <!-- Top Accent Bar -->
        <div class="h-2 bg-gradient-to-r from-red-600 to-red-400 w-full absolute top-0 left-0"></div>

        <!-- Header -->
        <div class="p-8 border-b border-slate-200 dark:border-slate-700 print:p-8">
            <div class="flex justify-between items-start">
                <div class="w-2/3">
                    <div class="flex items-center gap-4 mb-6">
                        <img src="{{ asset('logo.png') }}" alt="FRN Group" class="h-16 w-auto object-contain">
                        <div>
                            <div class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">FRN GROUP</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed mt-1">
                                Jl. Pura Demak No. 99 Batannyuh<br>
                                Denpasar, Bali - Indonesia<br>
                                <span class="flex items-center gap-2 mt-1">
                                    <span class="font-medium">WA:</span> 081936038183 <span class="mx-1">|</span> 
                                    <span class="font-medium">Telp:</span> 081338640021
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-1/3 text-right">
                    <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight mb-2">INVOICE</h1>
                    <div class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-4">#{{ $sale->number }}</div>
                    
                    @php
                        $statusLabel = $sale->status === 'paid' ? 'LUNAS' : ($sale->status === 'partial' ? 'BAYAR SEBAGIAN' : 'BELUM LUNAS');
                        $statusColor = $sale->status === 'paid' 
                            ? 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900/30 dark:text-green-300 dark:border-green-800' 
                            : ($sale->status === 'partial' 
                                ? 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900/30 dark:text-yellow-300 dark:border-yellow-800' 
                                : 'bg-red-100 text-red-800 border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-800');
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $statusColor }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="p-8 print:p-8">
            <!-- Info Grid -->
            <div class="grid grid-cols-2 gap-8 mb-8">
                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kepada</span>
                    <div class="text-lg font-bold text-slate-800 dark:text-white mb-1">{{ $sale->customer->name }}</div>
                    <div class="text-sm text-slate-600 dark:text-slate-400">
                        @if($sale->customer->phone)
                            <div class="flex items-center gap-2 mb-0.5">
                                <x-icon name="phone" class="w-3 h-3" /> {{ $sale->customer->phone }}
                            </div>
                        @endif
                        @if($sale->customer->email)
                            <div class="flex items-center gap-2">
                                <x-icon name="mail" class="w-3 h-3" /> {{ $sale->customer->email }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="text-right">
                    <div class="space-y-4">
                        <div>
                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Tanggal Invoice</span>
                            <div class="text-base font-semibold text-slate-800 dark:text-white">{{ $sale->sale_date->format('d F Y') }}</div>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Gudang Pengirim</span>
                            <div class="text-base font-semibold text-slate-800 dark:text-white">{{ optional($sale->warehouse)->name ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-hidden border border-slate-200 dark:border-slate-700 rounded-lg mb-8">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 uppercase text-xs font-bold tracking-wider">
                        <tr>
                            <th class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 w-2/5">Deskripsi Material</th>
                            <th class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 text-right">Berat (kg)</th>
                            <th class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 text-right">Harga Satuan</th>
                            <th class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach ($sale->items as $it)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 dark:text-white">{{ $it->material->name }}</div>
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-slate-600 dark:text-slate-300">
                                {{ number_format($it->quantity_weight, 2, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-slate-600 dark:text-slate-300">
                                Rp {{ number_format($it->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-800 dark:text-white">
                                Rp {{ number_format($it->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Summary & Notes -->
            <div class="grid grid-cols-2 gap-10">
                <div>
                    @if($sale->notes)
                    <div class="bg-slate-50 dark:bg-slate-700/30 p-4 rounded-lg border border-slate-100 dark:border-slate-700">
                        <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Catatan</span>
                        <div class="text-sm text-slate-600 dark:text-slate-400 italic">"{{ $sale->notes }}"</div>
                    </div>
                    @endif
                    
                    <div class="mt-8">
                        <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Operator</span>
                        <div class="text-sm text-slate-500 dark:text-slate-400">
                            <div class="font-semibold text-slate-800 dark:text-white">{{ optional($sale->user)->name }}</div>
                            <div class="text-xs">{{ $sale->updated_at ? $sale->updated_at->format('d/m/Y H:i') : '' }}</div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="bg-slate-50 dark:bg-slate-700/30 p-6 rounded-lg border border-slate-100 dark:border-slate-700 space-y-3">
                        <div class="flex justify-between items-center text-slate-600 dark:text-slate-400 text-sm">
                            <span>Subtotal</span>
                            <span class="font-bold text-slate-900 dark:text-white text-base">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                        </div>
                        
                        @if($deductionsAmount > 0)
                        <div class="flex justify-between items-center text-red-600 dark:text-red-400 text-sm">
                            <span>Potongan / Retur</span>
                            <span class="font-bold">- Rp {{ number_format($deductionsAmount, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        
                        <div class="flex justify-between items-center text-green-600 dark:text-green-400 text-sm">
                            <span>Sudah Dibayar</span>
                            <span class="font-bold">Rp {{ number_format($paidAmount, 0, ',', '.') }}</span>
                        </div>
                        
                        <!-- Keterangan Pembayaran -->
                        @if($sale->payments->where('notes', '!=', null)->count() > 0)
                        <div class="pt-2 border-t border-slate-200 dark:border-slate-600">
                            <div class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Keterangan Pembayaran:</div>
                            @foreach($sale->payments->where('notes', '!=', null) as $payment)
                            <div class="text-xs text-slate-600 dark:text-slate-300 mb-1">
                                <span class="font-medium">{{ $payment->payment_date->format('d/m/Y') }}:</span> 
                                {{ $payment->notes }}
                                @if($payment->user)
                                <span class="text-slate-400 dark:text-slate-500 text-xxs">(oleh {{ $payment->user->name }})</span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endif
                        
                        <div class="pt-4 mt-2 border-t border-slate-200 dark:border-slate-600 flex justify-between items-center">
                            <span class="font-bold text-slate-800 dark:text-white uppercase tracking-wider text-sm">Sisa Tagihan</span>
                            <span class="font-black text-red-600 dark:text-red-400 text-xl">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-12 pt-6 border-t border-slate-100 dark:border-slate-700 text-center">
                <p class="text-xs text-slate-400 dark:text-slate-500 leading-relaxed">
                    Terima kasih atas kerja sama Anda.<br>
                    Dokumen ini dibuat secara otomatis oleh sistem komputer dan sah tanpa tanda tangan.
                </p>
            </div>

            <!-- Watermark -->
            @if($sale->status == 'paid')
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-0">
                <div class="transform -rotate-12 border-4 border-green-600/20 rounded-xl px-12 py-4 text-center opacity-40">
                    <div class="text-6xl font-black text-green-600 uppercase tracking-widest">LUNAS</div>
                    <div class="text-sm font-bold text-green-600 uppercase tracking-widest mt-2">
                        Sah Tanpa Tanda Tangan
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Floating Controls -->
    <div class="fixed bottom-8 right-8 print:hidden z-50 flex flex-col gap-4">
        <!-- Fit to Screen Button -->
        <button id="fit-btn" onclick="toggleFitToScreen()" class="bg-slate-700 hover:bg-slate-600 text-white shadow-lg rounded-full p-4 transition-all hover:scale-110 focus:outline-none focus:ring-4 focus:ring-slate-300" title="Fit to Screen">
            <x-icon name="maximize" class="w-6 h-6" />
        </button>

        <!-- Print Button -->
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white shadow-lg rounded-full p-4 transition-all hover:scale-110 focus:outline-none focus:ring-4 focus:ring-blue-300" title="Print Invoice">
            <x-icon name="printer" class="w-6 h-6" />
        </button>
    </div>

    <script>
        function toggleFitToScreen() {
            const container = document.getElementById('invoice-container');
            const btn = document.getElementById('fit-btn');
            const isFit = container.classList.contains('scale-to-fit');
            
            if (!isFit) {
                const padding = 64; // Vertical padding
                const availableHeight = window.innerHeight - padding;
                const contentHeight = container.offsetHeight;
                const scale = availableHeight / contentHeight;
                
                if (scale < 1) {
                    container.style.transform = `scale(${scale})`;
                    container.classList.add('scale-to-fit');
                    // Change button style to active
                    btn.classList.remove('bg-slate-700', 'hover:bg-slate-600');
                    btn.classList.add('bg-green-600', 'hover:bg-green-500', 'ring-4', 'ring-green-300');
                }
            } else {
                container.style.transform = '';
                container.classList.remove('scale-to-fit');
                // Revert button style
                btn.classList.add('bg-slate-700', 'hover:bg-slate-600');
                btn.classList.remove('bg-green-600', 'hover:bg-green-500', 'ring-4', 'ring-green-300');
            }
        }
        
        // Auto-update scale on resize if active
        window.addEventListener('resize', () => {
            const container = document.getElementById('invoice-container');
            if (container.classList.contains('scale-to-fit')) {
                container.classList.remove('scale-to-fit'); // Reset to get natural height
                container.style.transform = '';
                toggleFitToScreen(); // Re-apply
            }
        });
    </script>
</body>
</html>