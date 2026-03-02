<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Harga Harian</title>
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
        <h1>Laporan Harga Harian - FRN Group</h1>
        <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p>
        <p>Tanggal Berlaku: {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Material</th>
                <th>Jenis</th>
                <th>Harga</th>
                <th>Mata Uang</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prices as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ optional($p->material)->name }}</td>
                    <td class="text-center">{{ $p->price_type === 'buy' ? 'Beli' : 'Jual' }}</td>
                    <td class="text-right">Rp {{ number_format($p->price, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $p->currency }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($p->effective_date)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
