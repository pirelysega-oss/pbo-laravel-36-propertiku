@extends('layouts.app')
@section('title', 'Kelola Transaksi · PropertiKu')
@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="fw-bold mb-0">Daftar Transaksi</h2>
        <a href="{{ route('admin.transaksi.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg me-1"></i>Tambah Transaksi</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Properti</th>
                    <th>Pembeli / Penyewa</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                    <tr>
                        <td><code>{{ $t->transaction_code ?? '-' }}</code></td>
                        <td>{{ $t->property->title }}</td>
                        <td>{{ $t->user->name }}</td>
                        <td class="fw-semibold">{{ $t->formatted_amount }}</td>
                        <td>{{ $t->transaction_date->format('d M Y') }}</td>
                        <td>
                            @php
                                $badge = match($t->status) {
                                    'selesai' => 'text-bg-success',
                                    'batal' => 'text-bg-danger',
                                    default => 'text-bg-warning',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ ucfirst($t->status) }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.transaksi.show', $t) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                                <a href="{{ route('admin.transaksi.edit', $t) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.transaksi.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center muted py-4">Belum ada data transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $transactions->links() }}</div>
</div>
@endsection
