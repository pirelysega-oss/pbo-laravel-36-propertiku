@extends('layouts.app')
@section('title', 'Survei Saya · PropertiKu')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="small text-uppercase text-warning fw-bold">Jadwal Kunjungan</span>
        <h2 class="fw-bold mb-0">Pengajuan Survei Saya</h2>
    </div>
    <a href="{{ route('home') }}" class="btn btn-outline-dark btn-sm">Cari Properti Lain</a>
</div>

<div class="card p-4">
    @if($inquiries->isEmpty())
        <div class="text-center py-4">
            <p class="muted mb-3">Belum ada pengajuan survei properti.</p>
            <a href="{{ route('home') }}" class="btn btn-gold">Lihat Katalog Properti</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Properti</th>
                        <th>Lokasi</th>
                        <th>Tanggal Survei</th>
                        <th>Status</th>
                        <th>Pesan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inquiries as $inquiry)
                        <tr>
                            <td>
                                <a href="{{ route('properties.show', $inquiry->property) }}" class="fw-semibold text-decoration-none">
                                    {{ $inquiry->property->title }}
                                </a>
                            </td>
                            <td>{{ $inquiry->property->location->city }}</td>
                            <td>{{ $inquiry->visit_date->format('d M Y') }}</td>
                            <td>
                                @php
                                    $badge = match($inquiry->status) {
                                        'disetujui' => 'text-bg-success',
                                        'ditolak' => 'text-bg-danger',
                                        'selesai' => 'text-bg-primary',
                                        default => 'text-bg-warning',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ ucfirst($inquiry->status) }}</span>
                            </td>
                            <td class="small muted">{{ $inquiry->message ?: '-' }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('inquiries.destroy', $inquiry) }}" onsubmit="return confirm('Batalkan pengajuan survei ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $inquiries->links() }}</div>
    @endif
</div>
@endsection

