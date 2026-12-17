@extends('layouts.app')
@section('title', $title . ' · PropertiKu')
@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="fw-bold mb-0">{{ $title }}</h2>
        <a class="btn btn-gold" href="{{ $createRoute }}"><i class="bi bi-plus-lg me-1"></i>Tambah Data</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ $resource === 'kategori' ? 'Nama' : 'Kota' }}</th>
                    <th>{{ $resource === 'kategori' ? 'Deskripsi' : 'Provinsi / Alamat' }}</th>
                    <th>Properti</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                    <tr>
                        <td class="fw-semibold">{{ $record->name ?? $record->city }}</td>
                        <td class="muted small">
                            @if($resource === 'kategori')
                                {{ $record->description ?: '-' }}
                            @else
                                {{ $record->province }}{{ $record->address ? ' · ' . $record->address : '' }}
                            @endif
                        </td>
                        <td><span class="badge text-bg-light border">{{ $record->properties_count ?? 0 }} unit</span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.' . $resource . '.edit', $record) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.' . $resource . '.destroy', $record) }}" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center muted py-4">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
