@extends('layouts.app')
@section('title','Apply Bon ke Penjualan')
@section('content')
<div class="container-xl">
    <div class="page-header d-print-none">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="page-title">
                    Apply Bon ke Penjualan
                </h2>
                <div class="text-muted mt-1">
                    <ol class="breadcrumb" aria-label="breadcrumbs">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('customer-credits.index') }}">Bon Customer</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Apply</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row row-cards">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-label">Customer</div>
                            <div class="fw-bold fs-3">{{ optional($customer_credit->customer)->name }}</div>
                            <div class="form-label mt-2">Tanggal</div>
                            <div>{{ \Carbon\Carbon::parse($customer_credit->credit_date)->format('d/m/Y') }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-label">Jumlah Bon</div>
                            <div class="text-primary fw-bold">Rp {{ number_format($customer_credit->amount,2) }}</div>
                            <div class="form-label mt-2">Sisa</div>
                            <div class="text-danger fw-bold">Rp {{ number_format($remaining_credit,2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Aplikasi</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('customer-credits.apply', $customer_credit) }}" method="POST" id="applyForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label required">Nomor Penjualan</label>
                            <input type="text" name="sale_number" class="form-control @error('sale_number') is-invalid @enderror" placeholder="mis. nomor nota" required>
                            @error('sale_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Jumlah Dipakai</label>
                            <input type="number" step="0.01" min="0.01" name="amount_applied" class="form-control @error('amount_applied') is-invalid @enderror" required>
                            @error('amount_applied')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-footer text-end">
                            <button type="submit" class="btn btn-primary">Apply</button>
                            <a href="{{ route('customer-credits.index') }}" class="btn btn-link">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Penjualan Terkait Customer</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $s)
                                <tr>
                                    <td>{{ $s->number }}</td>
                                    <td>{{ \Carbon\Carbon::parse($s->sale_date)->format('d/m/Y') }}</td>
                                    <td>Rp {{ number_format($s->total_amount,2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('applyForm').addEventListener('submit', function() {
        var btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = 'Processing...';
    });
</script>
@endsection
