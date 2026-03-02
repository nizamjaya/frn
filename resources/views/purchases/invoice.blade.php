<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice #{{ $purchase->number }}</title>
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
    
    <div id="invoice-container" class="w-full md:w-[210mm] min-h-[297mm] mx-auto bg-white dark:bg-slate-900 shadow-xl rounded-none md:rounded-xl overflow-hidden print:shadow-none print:rounded-none print:w-full print:min-h-0 relative transition-transform duration-300 origin-top p-8 print:p-0">
        
        <!-- Header -->
        <div class="mb-8 flex items-start justify-between border-b border-slate-200 pb-8 dark:border-slate-700 relative z-10">
            <div class="flex items-center gap-4">
                <img src="{{ asset('logo.png') }}" alt="FRN Group" class="h-16 w-auto">
                <div>
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">FRN GROUP</h1>
                    <div class="text-sm text-slate-500 dark:text-slate-400">
                        Jl. Pura Demak No. 99 Batannyuh<br>
                        Denpasar, Bali - Indonesia<br>
                        WA: 081936038183 | Telp. 081338640021
                        <!-- Watermark Lunas -->
        @if($purchase->status == 'paid')
        <div class="absolute inset-0 flex items-start justify-center pointer-events-none z-50 pt-24">
            <div class="transform -rotate-12 border-4 border-emerald-500 rounded-xl px-12 py-4 text-center opacity-40 bg-white/80 dark:bg-slate-900/80 backdrop-blur-sm">
                <div class="text-6xl font-black text-emerald-600 uppercase tracking-widest">LUNAS</div>
                <div class="text-sm font-bold text-emerald-700 uppercase tracking-widest mt-2">
                    Sah Tanpa Tanda Tangan
                </div>
            </div>
        </div>
        @endif
    </div>
                </div>
            </div>
            <div class="text-right">
                <h2 class="text-4xl font-extrabold text-indigo-700 dark:text-indigo-400">INVOICE</h2>
                <div class="mt-1 text-sm font-medium text-slate-500 dark:text-slate-400">#{{ $purchase->number }}</div>
                <div class="mt-4">
                    @php
                        $statusLabel = match($purchase->status) {
                            'paid' => 'LUNAS',
                            'partial' => 'BAYAR SEBAGIAN',
                            default => 'BELUM LUNAS'
                        };
                        $statusClass = match($purchase->status) {
                            'paid' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300',
                            'partial' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
                            default => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300'
                        };
                    @endphp
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Info -->
        <div class="mb-8 grid grid-cols-2 gap-8 relative z-10">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Kepada</h3>
                <div class="mt-1 text-lg font-bold text-slate-900 dark:text-white">{{ $purchase->supplier->name }}</div>
                <div class="text-sm text-slate-500 dark:text-slate-400">
                    {{ $purchase->supplier->phone }}<br>
                    {{ $purchase->supplier->email }}
                </div>
            </div>
            <div class="text-right">
                <div class="mb-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Tanggal Invoice</h3>
                    <div class="mt-1 font-medium text-slate-900 dark:text-white">{{ $purchase->purchase_date->format('d F Y') }}</div>
                </div>
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Gudang Penerima</h3>
                    <div class="mt-1 font-medium text-slate-900 dark:text-white">{{ optional($purchase->warehouse)->name ?? '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="mb-8 overflow-hidden rounded-lg border border-slate-200 dark:border-slate-700 relative z-10">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3 border-b border-slate-200 dark:border-slate-700">Deskripsi Material</th>
                        <th class="px-4 py-3 text-right border-b border-slate-200 dark:border-slate-700">Berat (kg)</th>
                        <th class="px-4 py-3 text-right border-b border-slate-200 dark:border-slate-700">Harga Satuan</th>
                        <th class="px-4 py-3 text-right border-b border-slate-200 dark:border-slate-700">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700 bg-white dark:bg-slate-900">
                    @foreach ($purchase->items as $it)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900 dark:text-slate-100">
                            {{ $it->material->name }}
                        </td>
                        <td class="px-4 py-3 text-right text-slate-600 dark:text-slate-400">
                            {{ number_format($it->quantity_weight, 2, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right text-slate-600 dark:text-slate-400">
                            Rp {{ number_format($it->unit_price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-slate-900 dark:text-slate-100">
                            Rp {{ number_format($it->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Summary & Footer -->
        <div class="grid grid-cols-2 gap-8 relative z-10">
            <div>
                @if($purchase->notes)
                <div class="rounded-lg bg-slate-50 p-4 border border-slate-200 dark:bg-slate-800 dark:border-slate-700">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Catatan</h4>
                    <p class="text-sm italic text-slate-600 dark:text-slate-300">"{{ $purchase->notes }}"</p>
                </div>
                @endif
                
                <div class="mt-6">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Operator</h4>
                    <div class="text-sm text-slate-600 dark:text-slate-400">
                        {{ optional($purchase->creator)->name }}<br>
                        {{ $purchase->updated_at ? $purchase->updated_at->format('d/m/Y H:i') : '' }}
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg bg-slate-50 p-6 dark:bg-slate-800">
                <div class="flex justify-between mb-3 text-sm">
                    <span class="text-slate-500 dark:text-slate-400">Subtotal</span>
                    <span class="font-bold text-slate-900 dark:text-white">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between mb-3 text-sm">
                    <span class="text-slate-500 dark:text-slate-400">Sudah Dibayar</span>
                    <span class="font-bold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($purchase->paid_amount, 0, ',', '.') }}</span>
                </div>
                
                <!-- Keterangan Pembayaran -->
                @if($purchase->payments->where('notes', '!=', null)->count() > 0)
                <div class="mb-3 pt-3 border-t border-slate-200 dark:border-slate-700">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block mb-2">Keterangan Pembayaran:</span>
                    @foreach($purchase->payments->where('notes', '!=', null) as $payment)
                    <div class="text-sm text-slate-700 dark:text-slate-300 mb-1">
                        <span class="font-medium">{{ $payment->payment_date->format('d/m/Y') }}:</span> 
                        {{ $payment->notes }}
                        @if($payment->user)
                        <span class="text-xs text-slate-500 dark:text-slate-400">(oleh {{ $payment->user->name }})</span>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
                
                <div class="flex justify-between pt-4 border-t border-slate-200 dark:border-slate-700">
                    <span class="text-base font-bold text-slate-900 dark:text-white">Sisa Tagihan</span>
                    <span class="text-base font-bold text-red-600 dark:text-red-400">Rp {{ number_format($purchase->remaining_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="mt-12 border-t border-slate-200 pt-8 text-center text-xs text-slate-500 dark:border-slate-700 dark:text-slate-400 relative z-10">
            <p>Terima kasih atas kerja sama Anda.<br>Dokumen ini dibuat secara otomatis oleh sistem komputer dan sah tanpa tanda tangan.</p>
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
                // Calculate scale to fit in viewport with some padding
                const padding = 40; 
                const availableHeight = window.innerHeight - padding;
                const availableWidth = window.innerWidth - padding;
                
                const contentHeight = container.offsetHeight;
                const contentWidth = container.offsetWidth;
                
                // Use the smaller scale factor to ensure it fits both width and height
                const scaleHeight = availableHeight / contentHeight;
                const scaleWidth = availableWidth / contentWidth;
                const scale = Math.min(scaleHeight, scaleWidth, 1); // Never scale up, only down
                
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
                container.classList.remove('scale-to-fit'); // Reset to get natural dimensions
                container.style.transform = '';
                // Re-calculate
                setTimeout(toggleFitToScreen, 100);
            }
        });
    </script>
</body>
</html>