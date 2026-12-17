@extends('layouts.app')
@section('title', 'Kelola Pengajuan Survei · PropertiKu')
@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="fw-bold mb-0">Daftar Pengajuan Survei</h2>
        <form method="GET" action="{{ route('admin.survei.index') }}" class="d-flex gap-2">
            <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach(['menunggu', 'disetujui', 'ditolak', 'selesai'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Pemohon</th>
                    <th>Properti</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Pesan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inquiries as $inquiry)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $inquiry->user->name }}</div>
                            <div class="small muted">{{ $inquiry->user->email }}</div>
                        </td>
                        <td>
                            <div>{{ $inquiry->property->title }}</div>
                            <div class="small muted">{{ $inquiry->property->location->city }}</div>
                        </td>
                        <td>{{ $inquiry->visit_date->format('d M Y') }}</td>
                        <td class="small muted">{{ $inquiry->message ?: '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.survei.update', $inquiry) }}" class="d-flex gap-1">
                                @csrf
                                @method('PUT')
                                <select class="form-select form-select-sm" name="status">
                                    @foreach(['menunggu', 'disetujui', 'ditolak', 'selesai'] as $status)
                                        <option value="{{ $status }}" @selected($inquiry->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                            </form>
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.survei.destroy', $inquiry) }}" onsubmit="return confirm('Hapus pengajuan survei ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center muted py-4">Belum ada pengajuan survei.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $inquiries->links() }}</div>
</div>
@endsection

