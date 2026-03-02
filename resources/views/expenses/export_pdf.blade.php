<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Pengeluaran</title>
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
        <h1>Laporan Pengeluaran - FRN Group</h1>
        <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p>
        @if($from || $to)
            <p>Periode: {{ $from ? \Carbon\Carbon::parse($from)->format('d/m/Y') : 'Awal' }} s/d {{ $to ? \Carbon\Carbon::parse($to)->format('d/m/Y') : 'Akhir' }}</p>
        @endif
    </div>

    <div class="summary-box">
        <h3>Ringkasan</h3>
        <table style="width: 50%">
            <tr>
                <td><strong>Total Pengeluaran</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($total, 2, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Akun</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $e)
                <tr>
                    <td class="text-center">{{ \Carbon\Carbon::parse($e->expense_date)->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($e->account)
                            {{ $e->account->code }} - {{ $e->account->name }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $e->notes }}</td>
                    <td class="text-right">Rp {{ number_format($e->amount, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data pengeluaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
