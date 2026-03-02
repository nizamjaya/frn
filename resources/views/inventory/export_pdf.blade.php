<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Mutasi Stok</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Mutasi Stok - FRN Group</h1>
        <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p>
        @if($from || $to)
            <p>Periode: {{ $from ? \Carbon\Carbon::parse($from)->format('d/m/Y') : 'Awal' }} s/d {{ $to ? \Carbon\Carbon::parse($to)->format('d/m/Y') : 'Akhir' }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Gudang</th>
                <th>Material</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Biaya Satuan</th>
                <th>Total</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $index => $mv)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $mv->movement_date->format('d/m/Y') }}</td>
                    <td>{{ optional($mv->warehouse)->name }}</td>
                    <td>{{ optional($mv->material)->name }}</td>
                    <td class="text-center">{{ $mv->movement_type }}</td>
                    <td class="text-right">{{ number_format($mv->quantity, 2, ',', '.') }} {{ optional($mv->material)->unit }}</td>
                    <td class="text-right">Rp {{ number_format($mv->unit_cost, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($mv->amount, 0, ',', '.') }}</td>
                    <td>{{ $mv->notes }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
