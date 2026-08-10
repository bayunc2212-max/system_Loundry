<tr id="item-row-{{ $index }}">
    <td>
        <select name="items[{{ $index }}][service_id]"
                class="form-select @error('items.'.$index.'.service_id') is-invalid @enderror" required>
            <option value="">-- Pilih Layanan --</option>
            @foreach ($services as $service)
                <option value="{{ $service->id }}"
                        {{ old('items.'.$index.'.service_id', $item['service_id'] ?? '') == $service->id ? 'selected' : '' }}>
                    {{ $service->name }} — {{ rupiah($service->price) }}/{{ $service->unit_type === 'kg' ? 'kg' : 'satuan' }}
                </option>
            @endforeach
        </select>
        @error('items.'.$index.'.service_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </td>
    <td>
        <input type="number" step="0.01" min="0.01" name="items[{{ $index }}][quantity]"
               class="form-control @error('items.'.$index.'.quantity') is-invalid @enderror"
               value="{{ old('items.'.$index.'.quantity', $item['quantity'] ?? '') }}" placeholder="0" required>
        @error('items.'.$index.'.quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </td>
    <td class="unit-cell text-muted">-</td>
    <td class="subtotal-cell text-end fw-semibold">Rp 0</td>
    <td class="text-end">
        <button type="button" class="btn btn-sm btn-outline-danger remove-item-btn">
            <i class="bi bi-x-lg"></i>
        </button>
    </td>
</tr>
