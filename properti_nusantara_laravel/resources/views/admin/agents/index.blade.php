@extends('layouts.app')
@section('title', 'Agen & Pengguna · PropertiKu')
@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="fw-bold mb-0">Daftar Agen &amp; Pengguna</h2>
        <a href="{{ route('admin.agen.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg me-1"></i>Tambah Agen / Pengguna</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Role</th>
                    <th>Properti</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agents as $agent)
                    <tr>
                        <td class="fw-semibold">{{ $agent->name }}</td>
                        <td>{{ $agent->email }}</td>
                        <td class="muted">{{ $agent->phone ?: '-' }}</td>
                        <td>
                            <span class="badge {{ $agent->role === 'admin' ? 'text-bg-warning' : 'text-bg-secondary' }}">
                                {{ strtoupper($agent->role) }}
                            </span>
                        </td>
                        <td>{{ $agent->properties_count ?? 0 }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.agen.edit', $agent) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                @if($agent->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.agen.destroy', $agent) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $agents->links() }}</div>
</div>
@endsection
