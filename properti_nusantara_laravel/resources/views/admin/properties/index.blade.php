@extends('layouts.app')
@section('title', 'Kelola Properti · PropertiKu')
@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-0">Kelola Properti</h2>
            <small class="muted">Daftar seluruh properti termasuk yang tersedia, terjual, dan disewa.</small>
        </div>
        <a href="{{ route('admin.properti.create') }}" class="btn btn-gold">
            <i class="bi bi-plus-lg me-1"></i>Tambah Properti
        </a>
    </div>

    <form method="GET" action="{{ route('admin.properti.index') }}" class="row g-2 mb-3">
        <div class="col-12 col-md-5">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari judul atau kode properti...">
        </div>
        <div class="col-6 col-md-3">
            <select class="form-select" name="status">
                <option value="">Semua status</option>
                @foreach(['tersedia', 'terjual', 'disewa'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-outline-dark">Filter</button>
            <a href="{{ route('admin.properti.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Harga</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($properties as $property)
                    <tr>
                        <td><code>{{ $property->code ?? '-' }}</code></td>
                        <td>
                            <a href="{{ route('properties.show', $property) }}" class="fw-semibold text-decoration-none">
                                {{ $property->title }}
                            </a>
                        </td>
                        <td>{{ $property->category->name }}</td>
                        <td>{{ $property->location->city }}</td>
                        <td>{{ $property->formatted_price }}</td>
                        <td>{{ ucfirst($property->type) }}</td>
                        <td>
                            <span class="badge {{ $property->status === 'tersedia' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ ucfirst($property->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.properti.edit', $property) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.properti.destroy', $property) }}" onsubmit="return confirm('Hapus properti ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center muted py-4">Belum ada data properti.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $properties->links() }}</div>
</div>
@endsection

