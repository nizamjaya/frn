<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $sale->number }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10pt;
            color: #2d3748;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .container {
            padding: 20px 0;
        }
        /* Top accent bar similar to web view */
        .accent-bar {
            height: 8px;
            background-color: #dc2626; /* Tailwind red-600 */
            margin-bottom: 30px;
        }
        .header {
            width: 100%;
            margin-bottom: 40px;
        }
        .company-name {
            font-size: 16pt;
            font-weight: 800;
            color: #0f172a; /* slate-900 */
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }
        .company-address {
            font-size: 9pt;
            color: #64748b; /* slate-500 */
            line-height: 1.4;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title h1 {
            font-size: 24pt;
            font-weight: 900;
            color: #0f172a; /* slate-900 */
            text-transform: uppercase;
            margin: 0;
            line-height: 1;
            letter-spacing: -1px;
        }
        .invoice-subtitle {
            font-size: 10pt;
            color: #64748b; /* slate-500 */
            text-transform: uppercase;
            font-weight: 700;
            margin-top: 5px;
            letter-spacing: 1px;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        .col-left { float: left; width: 60%; }
        .col-right { float: right; width: 35%; text-align: right; }
        
        .info-label {
            font-size: 7pt;
            text-transform: uppercase;
            color: #94a3b8; /* slate-400 */
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }
        .info-value {
            font-size: 10pt;
            font-weight: 600;
            color: #1e293b; /* slate-800 */
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            margin-top: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }
        th {
            background-color: #f8fafc; /* slate-50 */
            color: #64748b; /* slate-500 */
            font-size: 8pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 9pt;
            color: #334155; /* slate-700 */
            vertical-align: top;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: 700; color: #1e293b; }
        .small { font-size: 8pt; }
        .text-muted { color: #64748b; }
        
        .totals-table {
            float: right;
            width: 45%;
            background-color: #f8fafc; /* slate-50 */
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .totals-table table {
            margin: 0;
            border: none;
            background: transparent;
        }
        .totals-table td {
            padding: 5px 0;
            border-bottom: none;
            background: transparent;
        }
        .total-label {
            font-size: 9pt;
            color: #64748b; /* slate-500 */
            text-align: left;
        }
        .total-value {
            font-size: 11pt;
            font-weight: 700;
            color: #0f172a; /* slate-900 */
            text-align: right;
        }
        .grand-total .total-label,
        .grand-total .total-value {
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            font-size: 10pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1e293b;
        }
        .grand-total .total-value {
            font-size: 14pt;
            color: #dc2626; /* red-600 */
            font-weight: 900;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 8pt;
            color: #94a3b8; /* slate-400 */
            line-height: 1.5;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 7pt;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 5px;
            border: 1px solid transparent;
        }
        /* Tailwind colors for badges */
        .bg-paid { background-color: #dcfce7; color: #166534; border-color: #bbf7d0; } /* green-100/800/200 */
        .bg-partial { background-color: #fef9c3; color: #854d0e; border-color: #fde047; } /* yellow-100/800/200 */
        .bg-unpaid { background-color: #fee2e2; color: #991b1b; border-color: #fecaca; } /* red-100/800/200 */
        
        .notes-box {
            padding: 15px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-style: italic;
            color: #64748b;
            font-size: 9pt;
        }
        .logo {
            height: 60px;
            width: auto;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-12deg);
            z-index: 9999;
            text-align: center;
            width: 100%;
            opacity: 0.4;
            pointer-events: none;
        }
        
        .watermark-text {
            font-size: 60pt;
            font-weight: 900;
            color: #16a34a; /* green-600 */
            border: 4px solid #16a34a;
            padding: 10px 40px;
            border-radius: 15px;
            text-transform: uppercase;
            display: inline-block;
            line-height: 1;
            letter-spacing: 5px;
        }

        .watermark-subtext {
            margin-top: 15px;
            font-size: 10pt;
            font-weight: 700;
            color: #16a34a;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-align: center;
        }
    </style>
</head>
<body>
    @php
        $paidAmount = $sale->payments->sum('amount');
        $deductionsAmount = \App\Models\SalePaymentDeduction::whereHas('salePayment', function($q) use ($sale) {
            $q->where('sale_id', $sale->id);
        })->sum('amount');
        
        $totalPaid = $paidAmount + $deductionsAmount;
        $remaining = max(0, $sale->total_amount - $totalPaid);
    @endphp

    <div class="container">
        <div class="accent-bar"></div>
        <div class="header clearfix">
            <div class="col-left">
                <table style="width: 100%; margin: 0;">
                    <tr>
                        <td style="width: 65px; padding: 0; vertical-align: middle; border: none;">
                            <img src="{{ public_path('logo.png') }}" class="logo" alt="FRN Group">
                        </td>
                        <td style="padding-left: 15px; vertical-align: middle; border: none;">
                            <div class="company-name">FRN GROUP</div>
                            <div class="company-address">
                                Jl. Pura Demak No. 99 Batannyuh<br>
                                Denpasar, Bali - Indonesia<br>
                                WA: 081936038183 | Telp. 081338640021
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-right invoice-title">
                <h1>INVOICE</h1>
                <div class="invoice-subtitle">#{{ $sale->number }}</div>
                <div style="margin-top: 10px;">
                    @php
                        $statusClass = $sale->status === 'paid' ? 'bg-paid' : ($sale->status === 'partial' ? 'bg-partial' : 'bg-unpaid');
                        $statusLabel = $sale->status === 'paid' ? 'LUNAS' : ($sale->status === 'partial' ? 'BAYAR SEBAGIAN' : 'BELUM LUNAS');
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                </div>
            </div>
        </div>

        <div class="clearfix" style="margin-bottom: 40px;">
            <div class="col-left">
                <div class="info-label">KEPADA</div>
                <div class="info-value">{{ $sale->customer->name }}</div>
                <div class="company-address" style="margin-top: 2px;">
                    {{ $sale->customer->phone }}<br>
                    {{ $sale->customer->email }}
                </div>
            </div>
            <div class="col-right">
                <div style="margin-bottom: 10px;">
                    <div class="info-label">TANGGAL INVOICE</div>
                    <div class="info-value">{{ $sale->sale_date->format('d F Y') }}</div>
                </div>
                <div>
                    <div class="info-label">GUDANG PENGIRIM</div>
                    <div class="info-value">{{ optional($sale->warehouse)->name ?? '-' }}</div>
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 40%;">Deskripsi Material</th>
                    <th class="text-end">Berat (kg)</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->items as $it)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $it->material->name }}</div>
                        <!-- <div class="small text-muted">Kode: {{ $it->material->code ?? '-' }}</div> -->
                    </td>
                    <td class="text-end">{{ number_format($it->quantity_weight, 2, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($it->unit_price, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold">Rp {{ number_format($it->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="clearfix">
            <div class="col-left" style="width: 50%;">
                @if($sale->notes)
                <div style="margin-bottom: 20px;">
                    <div class="info-label" style="margin-bottom: 5px;">CATATAN</div>
                    <div class="notes-box">
                        "{{ $sale->notes }}"
                    </div>
                </div>
                @endif
                
                <!-- Keterangan Pembayaran -->
                @if($sale->payments->where('notes', '!=', null)->count() > 0)
                <div style="margin-bottom: 20px;">
                    <div class="info-label" style="margin-bottom: 5px;">KETERANGAN PEMBAYARAN</div>
                    @foreach($sale->payments->where('notes', '!=', null) as $payment)
                    <div style="margin-bottom: 8px; font-size: 8pt; color: #64748b;">
                        <span style="font-weight: 600;">{{ $payment->payment_date->format('d/m/Y') }}:</span> 
                        {{ $payment->notes }}
                        @if($payment->user)
                        <span style="color: #94a3b8;"> (oleh {{ $payment->user->name }})</span>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
                
                <div style="margin-top: 20px;">
                    <div class="info-label">OPERATOR</div>
                    <div class="company-address">
                        {{ optional($sale->user)->name }}<br>
                        {{ $sale->updated_at ? $sale->updated_at->format('d/m/Y H:i') : '' }}
                    </div>
                </div>
            </div>
            
            <div class="totals-table">
                <table style="width: 100%;">
                    <tr>
                        <td class="total-label">Subtotal</td>
                        <td class="total-value">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    @if($deductionsAmount > 0)
                    <tr>
                        <td class="total-label" style="color: #e53e3e;">Potongan / Retur</td>
                        <td class="total-value" style="color: #e53e3e;">- Rp {{ number_format($deductionsAmount, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="total-label">Sudah Dibayar</td>
                        <td class="total-value" style="color: #38a169;">Rp {{ number_format($paidAmount, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="grand-total">
                        <td class="total-label">Sisa Tagihan</td>
                        <td class="total-value">
                            Rp {{ number_format($remaining, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="footer">
            <p>Terima kasih atas kerja sama Anda.<br>Dokumen ini dibuat secara otomatis oleh sistem komputer dan sah tanpa tanda tangan.</p>
        </div>

        @if($sale->status == 'paid')
        <div class="watermark">
            <div class="watermark-text">LUNAS</div>
            <div class="watermark-subtext">
                Sah Tanpa Tanda Tangan
            </div>
        </div>
        @endif
    </div>
</body>
</html>