<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Saldo Stok</title>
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
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Saldo Stok - FRN Group</h1>
        <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gudang</th>
                <th>Material</th>
                <th>Stok</th>
                <th>Harga Rata-rata</th>
                <th>Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($balances as $index => $b)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ optional($b->warehouse)->name }}</td>
                    <td>{{ optional($b->material)->name }}</td>
                    <td class="text-right">{{ number_format($b->quantity_on_hand, 2, ',', '.') }} {{ optional($b->material)->unit }}</td>
                    <td class="text-right">Rp {{ number_format($b->avg_cost, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($b->quantity_on_hand * $b->avg_cost, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right">Total Nilai Keseluruhan</th>
                <th class="text-right">Rp {{ number_format($totalValue, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
