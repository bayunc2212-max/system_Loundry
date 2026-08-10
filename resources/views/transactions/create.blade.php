@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="mb-0 fw-bold">Transaksi Baru</h4>
</div>

<form method="POST" action="{{ route('transactions.store') }}" id="transactionForm">
    @csrf

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <label for="customer_id" class="form-label fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                    <select name="customer_id" id="customer_id"
                            class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->phone }})
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <label for="entry_date" class="form-label fw-semibold">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" name="entry_date" id="entry_date"
                           class="form-control @error('entry_date') is-invalid @enderror"
                           value="{{ old('entry_date', now()->toDateString()) }}" required>
                    @error('entry_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 bg-light">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="small text-muted mb-1">Estimasi Selesai</div>
                    <div class="fs-5 fw-bold" id="estimatedPreview">-</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Detail Layanan</strong>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
                <i class="bi bi-plus-lg"></i> Tambah Layanan
            </button>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0" id="itemsTable">
                <thead class="table-light">
                    <tr>
                        <th style="width: 35%;">Layanan <span class="text-danger">*</span></th>
                        <th style="width: 15%;">Quantity / Berat <span class="text-danger">*</span></th>
                        <th style="width: 15%;">Satuan</th>
                        <th class="text-end" style="width: 20%;">Subtotal</th>
                        <th style="width: 5%;"></th>
                    </tr>
                </thead>
                <tbody>
                    @if (old('items'))
                        @foreach (old('items') as $index => $item)
                            @include('transactions.partials.item-row', [
                                'index' => $index,
                                'services' => $services,
                                'item' => $item,
                            ])
                        @endforeach
                    @else
                        @include('transactions.partials.item-row', [
                            'index' => 0,
                            'services' => $services,
                            'item' => null,
                        ])
                    @endif
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <div class="text-muted small" id="itemsCount">1 layanan</div>
            <div class="d-flex align-items-center gap-3">
                <div class="fs-5 fw-bold">Total</div>
                <div class="fs-4 fw-bold text-primary" id="totalPreview">Rp 0</div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mb-5">
        <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-lg"></i> Simpan Transaksi</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-lg">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const services = @json($servicesForJs);

    const serviceMap = Object.fromEntries(services.map(s => [s.id, s]));

    function money(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function parseCurrency(text) {
        return parseInt(text.replace(/[^\d-]/g, ''), 10) || 0;
    }

    function updateRow(index) {
        const row = document.getElementById('item-row-' + index);
        if (!row) return;

        const select = row.querySelector('select[name="items[' + index + '][service_id]"]');
        const qtyInput = row.querySelector('input[name="items[' + index + '][quantity]"]');
        const unitCell = row.querySelector('.unit-cell');
        const subtotalCell = row.querySelector('.subtotal-cell');

        const service = serviceMap[select.value];
        const qty = parseFloat(qtyInput.value) || 0;

        if (service) {
            unitCell.textContent = service.unit_type === 'kg' ? 'kg' : 'satuan';
            subtotalCell.textContent = money(service.price * qty);
        } else {
            unitCell.textContent = '-';
            subtotalCell.textContent = money(0);
        }

        updateTotals();
    }

    function updateTotals() {
        let total = 0;
        let count = 0;
        const rows = document.querySelectorAll('[id^="item-row-"]');
        rows.forEach(row => {
            const subtotalText = row.querySelector('.subtotal-cell').textContent;
            total += parseCurrency(subtotalText);
            count++;
        });
        document.getElementById('totalPreview').textContent = money(total);
        document.getElementById('itemsCount').textContent = count + ' layanan';

        const maxDays = Math.max(0, ...rows.map(row => {
            const select = row.querySelector('select');
            const service = serviceMap[select.value];
            return service ? service.estimated_days : 0;
        }));

        const entryDate = document.getElementById('entry_date').value;
        if (entryDate && maxDays > 0) {
            const date = new Date(entryDate + 'T00:00:00');
            date.setDate(date.getDate() + maxDays);
            document.getElementById('estimatedPreview').textContent = date.toLocaleDateString('id-ID', {
                day: '2-digit', month: '2-digit', year: 'numeric'
            });
        } else {
            document.getElementById('estimatedPreview').textContent = '-';
        }
    }

    function addRow() {
        const tbody = document.querySelector('#itemsTable tbody');
        const lastRow = tbody.querySelector('[id^="item-row-"]');
        const nextIndex = lastRow
            ? parseInt(lastRow.id.split('-')[2], 10) + 1
            : 0;

        const row = document.createElement('tr');
        row.id = 'item-row-' + nextIndex;
        row.innerHTML = `
            <td>
                <select name="items[${nextIndex}][service_id]" class="form-select" required>
                    <option value="">-- Pilih Layanan --</option>
                    ${services.map(s => `<option value="${s.id}">${s.name} — ${money(s.price)}/${s.unit_type === 'kg' ? 'kg' : 'satuan'}</option>`).join('')}
                </select>
            </td>
            <td><input type="number" step="0.01" min="0.01" name="items[${nextIndex}][quantity]"
                       class="form-control" placeholder="0" required></td>
            <td class="unit-cell text-muted">-</td>
            <td class="subtotal-cell text-end fw-semibold">Rp 0</td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-item-btn"><i class="bi bi-x-lg"></i></button>
            </td>
        `;

        row.querySelector('.remove-item-btn').addEventListener('click', () => {
            row.remove();
            updateTotals();
        });
        row.querySelector('select').addEventListener('change', () => updateRow(nextIndex));
        row.querySelector('input').addEventListener('input', () => updateRow(nextIndex));

        tbody.appendChild(row);
        updateTotals();
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('addItemBtn').addEventListener('click', addRow);

        document.querySelectorAll('[id^="item-row-"]').forEach(row => {
            const index = parseInt(row.id.split('-')[2], 10);
            const select = row.querySelector('select');
            const qtyInput = row.querySelector('input');
            const removeBtn = row.querySelector('.remove-item-btn');

            select.addEventListener('change', () => updateRow(index));
            qtyInput.addEventListener('input', () => updateRow(index));
            if (removeBtn) {
                removeBtn.addEventListener('click', () => {
                    row.remove();
                    updateTotals();
                });
            }
            updateRow(index);
        });

        document.getElementById('entry_date').addEventListener('change', updateTotals);
    });
</script>
@endpush
