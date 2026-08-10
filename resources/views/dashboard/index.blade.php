@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Dashboard</h4>
        <small class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</small>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-receipt fs-3 text-primary"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold">{{ $stats['transactions_today'] }}</div>
                    <div class="text-muted small">Transaksi Hari Ini</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-info bg-opacity-10 p-3">
                    <i class="bi bi-arrow-repeat fs-3 text-info"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold">{{ $stats['in_progress'] }}</div>
                    <div class="text-muted small">Sedang Diproses</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success bg-opacity-10 p-3">
                    <i class="bi bi-check2-circle fs-3 text-success"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold">{{ $stats['completed'] }}</div>
                    <div class="text-muted small">Pesanan Selesai</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-cash-stack fs-3 text-warning"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold">{{ rupiah($stats['revenue']) }}</div>
                    <div class="text-muted small">Pendapatan Lunas Hari Ini</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Transaksi Terbaru</strong>
        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Tanggal Masuk</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentTransactions as $transaction)
                    <tr>
                        <td><a href="{{ route('transactions.show', $transaction) }}" class="text-decoration-none">{{ $transaction->invoice_no }}</a></td>
                        <td>{{ $transaction->customer->name }}</td>
                        <td>{{ $transaction->entry_date->format('d/m/Y') }}</td>
                        <td><span class="badge {{ $transaction->statusBadge() }}">{{ $transaction->statusLabel() }}</span></td>
                        <td><span class="badge {{ $transaction->paymentBadge() }}">{{ $transaction->paymentLabel() }}</span></td>
                        <td class="text-end fw-semibold">{{ rupiah($transaction->total) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
