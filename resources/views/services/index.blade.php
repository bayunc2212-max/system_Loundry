@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Data Layanan</h4>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('services.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Layanan
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Layanan</th>
                    <th>Perhitungan</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Estimasi Selesai</th>
                    <th class="text-center">Status</th>
                    @if (auth()->user()->isAdmin())
                        <th class="text-end">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr>
                        <td>{{ $services->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $service->name }}</td>
                        <td><span class="badge text-bg-info">{{ $service->unit_type === 'kg' ? 'Per Kg' : 'Per Satuan' }}</span></td>
                        <td class="text-end">{{ rupiah($service->price) }}</td>
                        <td class="text-center">{{ $service->estimated_days }} hari</td>
                        <td class="text-center">
                            <span class="badge {{ $service->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        @if (auth()->user()->isAdmin())
                            <td class="text-end">
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Ubah
                                </a>
                                <form method="POST" action="{{ route('services.destroy', $service) }}"
                                      class="d-inline" onsubmit="return confirm('Hapus layanan {{ $service->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $services->links() }}
</div>
@endsection
