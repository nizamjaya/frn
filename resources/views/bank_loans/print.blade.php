<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran Hutang Bank - {{ $bank_loan->loan_no }}</title>
    <style>
        @page {
            size: 14.8cm 21cm; /* A5 Portrait */
            margin: 1cm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9pt;
            line-height: 1.4;
            color: #333;
        }
        .header {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .logo {
            width: 55px;
            height: auto;
            margin-right: 15px;
        }
        .company-info {
            flex: 1;
        }
        .company-name {
            font-size: 13pt;
            font-weight: 800;
            margin: 0;
            color: #000;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .company-address {
            font-size: 8pt;
            margin: 3px 0 0;
            color: #555;
        }
        .title {
            text-align: center;
            font-size: 12pt;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 10px;
        }
        .metadata-box {
            display: flex;
            justify-content: space-between;
            font-size: 7.5pt;
            color: #666;
            margin-bottom: 15px;
            padding: 5px 10px;
            background-color: #f8f9fa;
            border-radius: 4px;
            border: 1px solid #e9ecef;
        }
        .metadata-item {
            display: flex;
            align-items: center;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 7pt;
            font-weight: 600;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 2px;
            margin-left: 5px;
        }
        .badge-success { background-color: #d1e7dd; color: #0f5132; }
        .badge-danger { background-color: #f8d7da; color: #842029; }
        .badge-info { background-color: #cff4fc; color: #055160; }
        
        .loan-info {
            width: 100%;
            margin-bottom: 20px;
            font-size: 9pt;
        }
        .loan-info td {
            padding: 3px 5px;
            vertical-align: top;
        }
        .loan-info strong {
            color: #000;
        }
        .table-transactions {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 8.5pt;
        }
        .table-transactions th, .table-transactions td {
            border: 1px solid #dee2e6;
            padding: 6px 8px;
            text-align: left;
        }
        .table-transactions th {
            background-color: #f1f3f5;
            color: #495057;
            text-align: center;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 7.5pt;
        }
        .table-transactions td {
            border-bottom-color: #dee2e6;
        }
        .table-transactions tr:nth-child(even) {
            background-color: #fcfcfc;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            font-size: 9pt;
        }
        .signature-box {
            width: 140px;
            text-align: center;
        }
        .signature-line {
            margin-top: 60px;
            border-bottom: 1px solid #333;
        }
        @media print {
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
            .metadata-box { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; }
            .badge-success { background-color: #d1e7dd !important; color: #0f5132 !important; }
            .badge-danger { background-color: #f8d7da !important; color: #842029 !important; }
            .badge-info { background-color: #cff4fc !important; color: #055160 !important; }
            .table-transactions th { background-color: #f1f3f5 !important; }
            .watermark { opacity: 0.2 !important; }
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 80pt;
            font-weight: bold;
            color: rgba(40, 167, 69, 0.4);
            border: 8px solid rgba(40, 167, 69, 0.4);
            padding: 10px 40px;
            z-index: 9999;
            opacity: 0.2;
            text-transform: uppercase;
            pointer-events: none;
            text-align: center;
        }
        .watermark-text {
            display: block;
            font-size: 14pt;
            margin-top: 10px;
            text-align: center;
            font-weight: normal;
            color: rgba(40, 167, 69, 0.4);
        }
        .validity-note {
            margin-top: 20px;
            font-style: italic;
            font-size: 8pt;
            color: #666;
            text-align: center;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 10px;">
        <button onclick="window.print()" style="padding: 5px 15px; cursor: pointer;">Cetak</button>
        <button onclick="window.close()" style="padding: 5px 15px; cursor: pointer;">Tutup</button>
    </div>

    @php
        $totalDisbursed = $bank_loan->transactions->where('type', 'disbursement')->sum('amount');
        $totalRepaid = $bank_loan->transactions->where('type', 'repayment')->sum('amount');
        $outstanding = $totalDisbursed - $totalRepaid;
    @endphp

    @if($outstanding <= 0)
    <div class="watermark">
        LUNAS
        <span class="watermark-text">Dibuat oleh sistem Fathur Romy Nizam Jaya Group<br>Sah tanpa tanda tangan</span>
    </div>
    @endif

    <div class="header">
        <img src="{{ asset('logo.png') }}" alt="Logo" class="logo" onerror="this.style.display='none'">
        <div class="company-info">
            <h1 class="company-name">FATHUR ROMY NIZAM JAYA GROUP</h1>
            <p class="company-address">Sistem Informasi Bisnis & Ekspedisi Sejahtera</p>
        </div>
    </div>

    <div class="metadata-box">
        <div class="metadata-item">
            Dicetak oleh: <strong>{{ auth()->user()->name ?? 'System' }}</strong>
        </div>
        <div class="metadata-item">
            Waktu Cetak: {{ now()->translatedFormat('d F Y, H:i') }} WITA
        </div>
    </div>

    <div class="title">Kartu Riwayat Pembayaran Hutang Bank</div>

    <table class="loan-info">
        <tr>
            <td width="25%"><strong>No. Pinjaman</strong></td>
            <td width="2%">:</td>
            <td width="73%">
                {{ $bank_loan->loan_no }}
                <span class="badge badge-info">{{ $bank_loan->bank_name }}</span>
            </td>
        </tr>
        <tr>
            <td><strong>Total Pinjaman</strong></td>
            <td>:</td>
            <td>Rp {{ number_format($bank_loan->principal_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Sisa Hutang</strong></td>
            <td>:</td>
            <td>
                @php
                    $totalDisbursed = $bank_loan->transactions->where('type', 'disbursement')->sum('amount');
                    $totalRepaid = $bank_loan->transactions->where('type', 'repayment')->sum('amount');
                    $outstanding = $totalDisbursed - $totalRepaid;
                @endphp
                <span style="font-size: 10pt; font-weight: bold;">Rp {{ number_format($outstanding, 0, ',', '.') }}</span>
                @if($outstanding <= 0)
                    <span class="badge badge-success">LUNAS</span>
                @else
                    <span class="badge badge-danger">BELUM LUNAS</span>
                @endif
            </td>
        </tr>
    </table>

    <table class="table-transactions">
        <thead>
            <tr>
                <th width="40">No</th>
                <th width="100">Tanggal</th>
                <th>Keterangan</th>
                <th width="120">Jumlah Bayar</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; $totalBayar = 0; @endphp
            @foreach($bank_loan->transactions->where('type', 'repayment') as $tx)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($tx->transaction_date)->format('d/m/Y') }}</td>
                <td>{{ $tx->notes ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($tx->amount, 0, ',', '.') }}</td>
            </tr>
            @php $totalBayar += $tx->amount; @endphp
            @endforeach
            @if($bank_loan->transactions->where('type', 'repayment')->isEmpty())
            <tr>
                <td colspan="4" class="text-center">Belum ada riwayat pembayaran</td>
            </tr>
            @endif
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total Terbayar</th>
                <th class="text-right">Rp {{ number_format($totalBayar, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p>Dibuat Oleh,</p>
            <div class="signature-line"></div>
            <p>( Admin )</p>
        </div>
        <div class="signature-box">
            <p>Mengetahui,</p>
            <div class="signature-line"></div>
            <p>( Pimpinan )</p>
        </div>
    </div>
    
    <div class="validity-note">
        Struk ini merupakan bukti pembayaran yang sah dan diterbitkan secara komputerisasi oleh sistem Fathur Romy Nizam Jaya Group.
    </div>
</body>
</html>