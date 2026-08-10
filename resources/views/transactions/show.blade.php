@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-sm me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="mb-0 fw-bold">{{ $transaction->invoice_no }}</h4>
            <small class="text-muted">Dibuat oleh {{ $transaction->user->name }}</small>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('transactions.print', $transaction) }}" target="_blank" class="btn btn-outline-primary">
            <i class="bi bi-printer"></i> Cetak Nota
        </a>
        <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-primary">
            <i class="bi bi-pencil"></i> Ubah Status
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-person"></i> Pelanggan</div>
                <div class="fw-semibold">{{ $transaction->customer->name }}</div>
                <div class="small text-muted">{{ $transaction->customer->phone }}</div>
                @if ($transaction->customer->address)
                    <div class="small text-muted">{{ $transaction->customer->address }}</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-calendar3"></i> Tanggal</div>
                <div class="fw-semibold">Masuk: {{ $transaction->entry_date->format('d/m/Y') }}</div>
                <div class="small text-muted">Estimasi selesai: {{ $transaction->estimated_date->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-box"></i> Status Pesanan</div>
                <span class="badge fs-6 {{ $transaction->statusBadge() }}">{{ $transaction->statusLabel() }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-cash"></i> Pembayaran</div>
                <span class="badge fs-6 {{ $transaction->paymentBadge() }}">{{ $transaction->paymentLabel() }}</span>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><strong>Rincian Layanan</strong></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Layanan</th>
                    <th class="text-center">Quantity / Berat</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->items as $item)
                    <tr>
                        <td>{{ $item->service_name }}</td>
                        <td class="text-center">{{ number_format($item->quantity, 2, ',', '.') }} {{ $item->unit_type }}</td>
                        <td class="text-end">{{ rupiah($item->price) }}</td>
                        <td class="text-end fw-semibold">{{ rupiah($item->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <td colspan="3" class="text-end fw-bold">Total</td>
                    <td class="text-end fw-bold fs-5">{{ rupiah($transaction->total) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
