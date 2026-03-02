<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Cash Book</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10pt;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            padding: 0;
            font-size: 16pt;
        }
        .header p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 5px;
            font-size: 9pt;
        }
        th {
            background-color: #f0f0f0;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .summary-box {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Cash Book - FRN Group</h1>
        <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p>
        @if($from || $to)
            <p>Periode: {{ $from ? \Carbon\Carbon::parse($from)->format('d/m/Y') : 'Awal' }} s/d {{ $to ? \Carbon\Carbon::parse($to)->format('d/m/Y') : 'Akhir' }}</p>
        @endif
    </div>

    <div class="summary-box">
        <h3>Ringkasan</h3>
        <table style="width: 50%">
            <tr>
                <td>Total CASH IN</td>
                <td class="text-right">Rp {{ number_format($totalCashIn, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total CASH OUT</td>
                <td class="text-right">Rp {{ number_format($totalCashOut, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total ADMINISTRATIF</td>
                <td class="text-right">Rp {{ number_format($totalAdministrative, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total TABUNGAN (Saldo)</td>
                <td class="text-right">Rp {{ number_format($totalSaving, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Total Kas Fisik</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($total, 2, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Akun Kas</th>
                <th>Lawan Akun</th>
                <th>Keterangan</th>
                <th>Masuk</th>
                <th>Keluar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entries as $e)
                @php
                    $in = 0;
                    $out = 0;
                    if (in_array($e->category, ['cash_in', 'saving'])) {
                        $in = $e->amount;
                    } else {
                        $out = $e->amount;
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ \Carbon\Carbon::parse($e->transaction_date)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ strtoupper(str_replace('_', ' ', $e->category)) }}</td>
                    <td>{{ optional($e->cashAccount)->name }}</td>
                    <td>{{ optional($e->account)->name ?? '-' }}</td>
                    <td>{{ $e->notes }}</td>
                    <td class="text-right">Rp {{ number_format($in, 2, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($out, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
