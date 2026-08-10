@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Data Transaksi</h4>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Transaksi Baru
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('transactions.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label for="search" class="form-label small mb-1">Cari Invoice / Pelanggan</label>
                <input type="text" name="search" id="search" class="form-control form-control-sm"
                       value="{{ request('search') }}" placeholder="Contoh: LND-20260101-001">
            </div>
            <div class="col-6 col-md-2">
                <label for="status" class="form-label small mb-1">Status Pesanan</label>
                <select name="status" id="status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach (['diterima', 'diproses', 'selesai', 'diambil'] as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="payment_status" class="form-label small mb-1">Pembayaran</label>
                <select name="payment_status" id="payment_status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="belum_lunas" {{ request('payment_status') === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    <option value="lunas" {{ request('payment_status') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Tanggal Masuk</th>
                    <th>Estimasi Selesai</th>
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
                        <td>{{ $transaction->customer->name }}</td>
                        <td>{{ $transaction->entry_date->format('d/m/Y') }}</td>
                        <td>{{ $transaction->estimated_date->format('d/m/Y') }}</td>
                        <td><span class="badge {{ $transaction->statusBadge() }}">{{ $transaction->statusLabel() }}</span></td>
                        <td><span class="badge {{ $transaction->paymentBadge() }}">{{ $transaction->paymentLabel() }}</span></td>
                        <td class="text-end fw-semibold">{{ rupiah($transaction->total) }}</td>
                        <td class="text-end text-nowrap">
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
                        <td colspan="8" class="text-center text-muted py-4">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $transactions->links() }}
</div>
@endsection
