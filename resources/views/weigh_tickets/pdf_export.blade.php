<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Tiket Timbangan</title>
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
        .footer {
            margin-top: 20px;
            font-size: 9pt;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Tiket Timbangan - FRN Group</h1>
        <p>
            Periode: 
            {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }} 
            s/d 
            {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Akhir' }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No Tiket</th>
                <th>Tanggal</th>
                <th>Arah</th>
                <th>Kendaraan</th>
                <th>Supir</th>
                <th>Material</th>
                <th>Pihak Terkait</th>
                <th>Netto (Kg)</th>
                <th>Biaya (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $t)
                <tr>
                    <td>{{ $t->ticket_no }}</td>
                    <td>{{ $t->ticket_date->format('d/m/Y H:i') }}</td>
                    <td class="text-center">{{ $t->direction }}</td>
                    <td>{{ $t->vehicle_no }}</td>
                    <td>{{ $t->driver_name }}</td>
                    <td>{{ optional($t->material)->name }}</td>
                    <td>
                        @if($t->direction==='IN')
                            {{ optional($t->supplier)->name }}
                        @else
                            {{ optional($t->customer)->name }}
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($t->net_weight, 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($t->weigh_fee, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if(in_array($t->status, ['paid', 'completed']))
                            Lunas
                        @elseif($t->status == 'partial')
                            Dibayar Sebagian
                        @else
                            Pending
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="8" class="text-right">Total Pendapatan (Lunas)</th>
                <th class="text-right">{{ number_format($totalRevenue, 0, ',', '.') }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>