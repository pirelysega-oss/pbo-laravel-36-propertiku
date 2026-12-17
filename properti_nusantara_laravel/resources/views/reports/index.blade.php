@extends('layouts.app')
@section('title', ($report['title'] ?? 'Laporan') . ' · PropertiKu')
@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <span class="badge text-bg-warning mb-2">Mode: {{ strtoupper($report['mode']) }}</span>
            <h2 class="fw-bold mb-1">{{ $report['title'] ?? 'Laporan Properti' }}</h2>
            <p class="muted mb-0">Dibuat pada {{ $report['generated_at'] }}</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-dark btn-sm">Kembali ke Dashboard</a>
    </div>

    <div class="row g-3 my-2">
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded-3">
                <div class="small muted">Total Data</div>
                <div class="h3 fw-bold text-warning mb-0">{{ $report['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded-3">
                <div class="small muted">Total Nilai</div>
                <div class="h5 fw-bold mb-0">{{ $report['formatted_total_value'] ?? '-' }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded-3">
                <div class="small muted">Tersedia</div>
                <div class="h4 fw-bold text-success mb-0">{{ $report['available_count'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded-3">
                <div class="small muted">Terjual / Disewa</div>
                <div class="h4 fw-bold mb-0">{{ ($report['sold_count'] ?? 0) + ($report['rented_count'] ?? 0) }}</div>
            </div>
        </div>
    </div>

    <div class="table-responsive mt-3">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['records'] as $row)
                    <tr>
                        <td><code>{{ $row['code'] ?? '-' }}</code></td>
                        <td>{{ $row['title'] }}</td>
                        <td>{{ $row['category']['name'] ?? '-' }}</td>
                        <td>{{ $row['location']['city'] ?? '-' }}</td>
                        <td>Rp {{ number_format($row['price'], 0, ',', '.') }}</td>
                        <td><span class="badge text-bg-secondary">{{ $row['status'] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center muted py-4">Belum ada data properti.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
