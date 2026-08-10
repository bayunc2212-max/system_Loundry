@extends('layouts.app')

@section('title', 'Ubah Layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-6">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('services.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="mb-0 fw-bold">Ubah Layanan</h4>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('services.update', $service) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $service->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Perhitungan <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="unit_type" id="unit_kg" value="kg"
                                       {{ old('unit_type', $service->unit_type) === 'kg' ? 'checked' : '' }}>
                                <label class="form-check-label" for="unit_kg">Per Kg</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="unit_type" id="unit_satuan" value="satuan"
                                       {{ old('unit_type', $service->unit_type) === 'satuan' ? 'checked' : '' }}>
                                <label class="form-check-label" for="unit_satuan">Per Satuan</label>
                            </div>
                        </div>
                        @error('unit_type')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" step="0.01" min="0"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $service->price) }}" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="estimated_days" class="form-label">Estimasi Selesai (hari) <span class="text-danger">*</span></label>
                            <input type="number" name="estimated_days" id="estimated_days" min="1"
                                   class="form-control @error('estimated_days') is-invalid @enderror"
                                   value="{{ old('estimated_days', $service->estimated_days) }}" required>
                            @error('estimated_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-4 form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                               {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Layanan aktif</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
                        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
