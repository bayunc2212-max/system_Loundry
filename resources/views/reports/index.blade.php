@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Laporan Transaksi</h4>
    <button type="button" class="btn btn-outline-primary" onclick="window.print()">
        <i class="bi bi-printer"></i> Cetak Laporan
    </button>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label for="start_date" class="form-label small mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" class="form-control form-control-sm"
                       value="{{ $startDate }}">
            </div>
            <div class="col-12 col-md-4">
                <label for="end_date" class="form-label small mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" class="form-control form-control-sm"
                       value="{{ $endDate }}">
            </div>
            <div class="col-12 col-md-4">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="bi bi-filter"></i> Tampilkan Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-3">
                <div class="text-muted small">Total Transaksi</div>
                <div class="fs-3 fw-bold">{{ $totalTransactions }}</div>
                <small class="text-muted">{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</small>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-3">
                <div class="text-muted small">Total Pendapatan (Lunas)</div>
                <div class="fs-3 fw-bold text-success">{{ rupiah($totalRevenue) }}</div>
                <small class="text-muted">Dari {{ $transactions->where('payment_status', 'lunas')->count() }} transaksi lunas</small>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><strong>Detail Transaksi</strong></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td class="fw-semibold">{{ $transaction->invoice_no }}</td>
                        <td>{{ $transaction->entry_date->format('d/m/Y') }}</td>
                        <td>{{ $transaction->customer->name }}</td>
                        <td>
                            @foreach ($transaction->items as $item)
                                <div class="small">
                                    {{ $item->service_name }} —
                                    {{ number_format($item->quantity, 2, ',', '.') }} {{ $item->unit_type }} —
                                    {{ rupiah($item->subtotal) }}
                                </div>
                            @endforeach
                        </td>
                        <td><span class="badge {{ $transaction->statusBadge() }}">{{ $transaction->statusLabel() }}</span></td>
                        <td><span class="badge {{ $transaction->paymentBadge() }}">{{ $transaction->paymentLabel() }}</span></td>
                        <td class="text-end fw-semibold">{{ rupiah($transaction->total) }}</td>
                        <td class="text-end">
                            <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('transactions.print', $transaction) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-printer"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi pada rentang tanggal tersebut.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    @media print {
        .navbar, .btn, form, .card-header .btn { display: none !important; }
        body { background: #fff; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
@endsection
