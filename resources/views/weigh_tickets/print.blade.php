<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket Timbangan {{ $ticket->ticket_no }}</title>
    <!-- Tabler Core -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css" rel="stylesheet"/>
    <style>
        @import url('https://rsms.me/inter/inter.css');
        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }
        body {
            font-feature-settings: "cv03", "cv04", "cv11";
            background-color: white;
            color: #1a202c;
            font-size: 14px;
        }
        .paper {
            max-width: 80mm;
            margin: 0 auto;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 4rem;
            font-weight: 900;
            color: rgba(220, 38, 38, 0.15);
            border: 4px solid rgba(220, 38, 38, 0.15);
            padding: 0.5rem 2rem;
            border-radius: 0.5rem;
            pointer-events: none;
            z-index: 1;
            user-select: none;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .logo-img {
            max-height: 50px;
            width: auto;
            margin-bottom: 10px;
        }
        .ticket-header {
            text-align: center;
            border-bottom: 2px dashed #cbd5e1;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .data-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            align-items: center;
        }
        .label {
            color: #64748b;
            font-weight: 500;
        }
        .value {
            font-weight: 600;
            text-align: right;
            color: #0f172a;
        }
        .badge-elegant {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-in {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .badge-out {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .weight-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px;
            margin: 15px 0;
        }
        .net-weight {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            text-align: right;
        }
        .highlight-weight {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            text-align: right;
            line-height: 1.2;
        }
        .highlight-weight span {
            font-size: 1rem;
            font-weight: 600;
            /* color: #64748b; Remove this to keep it dark like the number */
        }
        .divider {
            border-top: 1px dashed #cbd5e1;
            margin: 15px 0;
        }
        .footer-sign {
            margin-top: 30px;
        }
        .sign-line {
            border-top: 1px solid #94a3b8;
            width: 80%;
            margin: 0 auto;
        }
        @media print {
            .btn-print { display: none !important; }
            .paper { 
                width: 100%; 
                max-width: none; 
                padding: 0; 
                border: none;
            }
            body { 
                -webkit-print-color-adjust: exact; 
                print-color-adjust: exact; 
            }
        }
    </style>
</head>
<body>
    <div class="paper">
        @if(in_array($ticket->status, ['paid', 'completed']))
            <div class="watermark">LUNAS</div>
        @endif
        <div class="mb-3 text-center btn-print">
            <button class="btn btn-primary" onclick="window.print()">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" /><path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" /><path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z" /></svg>
                Cetak
            </button>
        </div>
        
        <div class="ticket-header">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="logo-img">
            <h2 class="m-0 fw-bold" style="font-size: 1.25rem;">FRN GROUP</h2>
            <div class="text-muted small mb-1">Jl. Pura Demak No. 99 Batannyuh</div>
            <div class="badge bg-dark text-white px-3 py-1 rounded-pill mt-2">
                NO: {{ $ticket->ticket_no }}
            </div>
        </div>

        <div class="data-row">
            <span class="label">Tanggal</span>
            <span class="value">{{ $ticket->ticket_date->format('d/m/Y H:i') }}</span>
        </div>
        
        <div class="data-row">
            <span class="label">Arah</span>
            <span class="value">
                @if($ticket->direction === 'IN')
                    <span class="badge-elegant badge-in">MASUK <i class="ti ti-arrow-down-left ms-1"></i></span>
                @else
                    <span class="badge-elegant badge-out">KELUAR <i class="ti ti-arrow-up-right ms-1"></i></span>
                @endif
            </span>
        </div>

        <div class="divider"></div>

        <div class="data-row">
            <span class="label">No Kendaraan</span>
            <span class="value">{{ $ticket->vehicle_no ?: '-' }}</span>
        </div>
        <div class="data-row">
            <span class="label">Supir</span>
            <span class="value">{{ $ticket->driver_name ?: '-' }}</span>
        </div>
        <div class="data-row">
            <span class="label">Material</span>
            <span class="value">{{ optional($ticket->material)->name ?: '-' }}</span>
        </div>
        <div class="data-row">
            <span class="label">Pihak Terkait</span>
            <span class="value">
                @if($ticket->direction==='IN')
                    {{ optional($ticket->supplier)->name ?: '-' }}
                @else
                    {{ optional($ticket->customer)->name ?: '-' }}
                @endif
            </span>
        </div>
        <div class="data-row">
            <span class="label">Gudang</span>
            <span class="value">{{ optional($ticket->warehouse)->name ?: '-' }}</span>
        </div>

        @php
            $g = $ticket->gross_weight ?? 0;
            $t = $ticket->tare_weight ?? 0;
            $n = $ticket->net_weight ?? 0;

            $highlight = 'netto';
            if ($g == 0 && $t > 0) {
                $highlight = 'tara';
            } elseif ($g > 0 && $t == 0) {
                $highlight = 'bruto';
            }
        @endphp

        <div class="weight-box">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="label {{ $highlight === 'bruto' ? 'fw-bold text-dark' : '' }}">Bruto</span>
                <span class="{{ $highlight === 'bruto' ? 'highlight-weight' : 'value' }}">
                    {{ number_format($g, 2, ',', '.') }} @if($highlight === 'bruto') <span>kg</span> @else kg @endif
                </span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="label {{ $highlight === 'tara' ? 'fw-bold text-dark' : '' }}">Tara</span>
                <span class="{{ $highlight === 'tara' ? 'highlight-weight' : 'value' }}">
                    {{ number_format($t, 2, ',', '.') }} @if($highlight === 'tara') <span>kg</span> @else kg @endif
                </span>
            </div>
            <div class="divider my-2"></div>
            <div class="d-flex justify-content-between align-items-center">
                <span class="label {{ $highlight === 'netto' ? 'fw-bold text-dark' : '' }}">NETTO</span>
                <span class="{{ $highlight === 'netto' ? 'highlight-weight' : 'value' }}">
                    {{ number_format($n, 2, ',', '.') }} @if($highlight === 'netto') <span>kg</span> @else kg @endif
                </span>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2 px-2">
            <span class="label">Biaya Timbangan</span>
            <span class="fw-bold fs-3 text-primary">Rp {{ number_format($ticket->weigh_fee, 0, ',', '.') }}</span>
        </div>

        @if(!empty($ticket->notes))
        <div class="mt-3 px-2">
            <div class="label small mb-1">Catatan:</div>
            <div class="small fst-italic text-muted border-start border-3 border-primary ps-2">
                {{ $ticket->notes }}
            </div>
        </div>
        @endif

        <div class="row mt-5 text-center small footer-sign">
            <div class="col-6">
                <div class="mb-5 text-muted">Petugas Timbang</div>
                <div class="sign-line"></div>
                <div class="mt-1 fw-bold">{{ auth()->user()->name ?? 'Admin' }}</div>
            </div>
            <div class="col-6">
                <div class="mb-5 text-muted">Supir / Pembawa</div>
                <div class="sign-line"></div>
                <div class="mt-1 fw-bold">{{ $ticket->driver_name ?: '................' }}</div>
            </div>
        </div>
        
        <div class="text-center mt-4 text-muted small" style="font-size: 10px;">
            Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}
        </div>
    </div>
</body>
</html>
