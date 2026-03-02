<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Celengan Timbangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page {
            margin: 1cm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
        }
        .header {
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        .summary-card {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        .table th,
        .table td {
            border: 1px solid #e5e7eb;
            padding: 0.5rem;
            text-align: left;
        }
        .table th {
            background-color: #f9fafb;
            font-weight: 600;
        }
        .text-right {
            text-align: right;
        }
        .bg-emerald-100 { background-color: #d1fae5; }
        .bg-amber-100 { background-color: #fef3c7; }
        .bg-blue-100 { background-color: #dbeafe; }
        .text-emerald-600 { color: #059669; }
        .text-amber-600 { color: #d97706; }
        .text-blue-600 { color: #2563eb; }
    </style>
</head>
<body class="bg-white text-slate-900">
    <div class="header">
        <h1 class="text-2xl font-bold text-center text-slate-900">Laporan Celengan Timbangan</h1>
        <p class="text-center text-slate-600">Periode: {{ now()->format('d F Y') }}</p>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="summary-card bg-emerald-100">
            <div class="text-sm font-medium text-emerald-600">Total Saldo Timbangan</div>
            <div class="text-2xl font-bold text-emerald-600">
                Rp {{ number_format($totalSavingsIn, 0, ',', '.') }}
            </div>
        </div>

        <div class="summary-card bg-amber-100">
            <div class="text-sm font-medium text-amber-600">Total Penarikan</div>
            <div class="text-2xl font-bold text-amber-600">
                Rp {{ number_format($totalSavingsOut, 0, ',', '.') }}
            </div>
        </div>

        <div class="summary-card bg-blue-100">
            <div class="text-sm font-medium text-blue-600">Sisa Saldo Timbangan</div>
            <div class="text-2xl font-bold text-blue-600">
                Rp {{ number_format($currentSavings, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Savings In Transactions --}}
    <h2 class="text-lg font-semibold text-slate-900 mt-8 mb-4">Transaksi Setoran</h2>
    @if($savingsIn->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Akun</th>
                    <th class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($savingsIn as $transaction)
                <tr>
                    <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                    <td>{{ $transaction->notes ?? 'Setoran Timbangan' }}</td>
                    <td>{{ $transaction->account->code }} - {{ $transaction->account->name }}</td>
                    <td class="text-right">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="font-semibold">
                    <td colspan="3" class="text-right">Total Setoran:</td>
                    <td class="text-right">Rp {{ number_format($totalSavingsIn, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @else
        <p class="text-slate-500 italic">Tidak ada transaksi setoran</p>
    @endif

    {{-- Savings Out Transactions --}}
    <h2 class="text-lg font-semibold text-slate-900 mt-8 mb-4">Transaksi Penarikan</h2>
    @if($savingsOut->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Akun Tujuan</th>
                    <th class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($savingsOut as $transaction)
                <tr>
                    <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                    <td>{{ $transaction->notes ?? 'Penarikan Timbangan' }}</td>
                    <td>{{ $transaction->account->code }} - {{ $transaction->account->name }}</td>
                    <td class="text-right">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="font-semibold">
                    <td colspan="3" class="text-right">Total Penarikan:</td>
                    <td class="text-right">Rp {{ number_format($totalSavingsOut, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @else
        <p class="text-slate-500 italic">Tidak ada transaksi penarikan</p>
    @endif

    <div class="mt-8 pt-4 border-t border-slate-300">
        <p class="text-sm text-slate-600">Dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
    </div>
</body>
</html>