<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota {{ $transaction->invoice_no }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .nota {
            max-width: 420px;
            margin: 2rem auto;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            padding: 1.75rem;
        }

        .nota-title {
            font-size: 1.35rem;
            font-weight: 700;
        }

        .divider {
            border-top: 1.5px dashed #adb5bd;
            margin: 0.9rem 0;
        }

        @media print {
            body {
                background: #fff;
            }

            .no-print {
                display: none !important;
            }

            .nota {
                max-width: 100%;
                margin: 0;
                border: none;
                border-radius: 0;
                padding: 0.5rem;
            }

            @page {
                margin: 12mm;
            }
        }
    </style>
</head>
<body>

<div class="text-center no-print mt-4 mb-2">
    <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-outline-secondary me-2">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <button type="button" class="btn btn-primary" onclick="window.print()">
        <i class="bi bi-printer"></i> Cetak
    </button>
</div>

<div class="nota">
    <div class="text-center mb-3">
        <div class="nota-title">{{ config('app.name') }}</div>
        <div class="small text-muted">Nota Laundry</div>
    </div>

    <div class="d-flex justify-content-between">
        <div class="small">
            <div class="fw-semibold">Invoice: {{ $transaction->invoice_no }}</div>
            <div>Tanggal: {{ $transaction->entry_date->format('d/m/Y') }}</div>
            <div>Estimasi selesai: {{ $transaction->estimated_date->format('d/m/Y') }}</div>
        </div>
    </div>

    <div class="divider"></div>

    <div class="small mb-2">
        <div class="fw-semibold">Pelanggan</div>
        <div>{{ $transaction->customer->name }}</div>
        <div class="text-muted">{{ $transaction->customer->phone }}</div>
        @if ($transaction->customer->address)
            <div class="text-muted">{{ $transaction->customer->address }}</div>
        @endif
    </div>

    <div class="divider"></div>

    <table class="table table-sm small mb-1">
        <thead>
            <tr>
                <th>Layanan</th>
                <th class="text-center">Qty</th>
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
                    <td class="text-end">{{ rupiah($item->subtotal) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-between align-items-center fw-bold mt-2">
        <span>Total</span>
        <span class="fs-5">{{ rupiah($transaction->total) }}</span>
    </div>

    <div class="divider"></div>

    <div class="d-flex justify-content-between small">
        <div>
            <div class="text-muted">Status Pesanan</div>
            <div class="fw-semibold">{{ $transaction->statusLabel() }}</div>
        </div>
        <div class="text-end">
            <div class="text-muted">Pembayaran</div>
            <div class="fw-semibold">{{ $transaction->paymentLabel() }}</div>
        </div>
    </div>

    <div class="divider"></div>

    <div class="small text-center text-muted">
        Terima kasih atas kepercayaan Anda.<br>
        Diinput oleh {{ $transaction->user->name }} pada {{ $transaction->created_at->format('d/m/Y H:i') }}
    </div>
</div>

</body>
</html>
