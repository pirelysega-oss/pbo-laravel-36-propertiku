@extends('layouts.app')
@section('title', 'Dashboard · PropertiKu')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="small text-uppercase text-warning fw-bold">
            {{ $isAdmin ? 'Panel Administrator' : 'Portal Pengguna' }}
        </span>
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="muted mb-0">Halo, {{ auth()->user()->name }}. Selamat datang kembali.</p>
    </div>
    @if($isAdmin)
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.properti.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg me-1"></i>Tambah Properti</a>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-dark"><i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan</a>
        </div>
    @else
        <a href="{{ route('smart-matching.index') }}" class="btn btn-gold"><i class="bi bi-stars me-1"></i>Smart Matching</a>
    @endif
</div>

@if($isAdmin)
    <div class="row g-3 mb-4">
        @foreach([
            ['Total Properti', $propertyCount, 'bi-buildings', route('admin.properti.index')],
            ['Tersedia', $availableCount, 'bi-house-check', route('admin.properti.index')],
            ['Kategori', $categoryCount, 'bi-tags', route('admin.kategori.index')],
            ['Lokasi', $locationCount, 'bi-geo-alt', route('admin.lokasi.index')],
            ['Survei Menunggu', $pendingInquiryCount, 'bi-calendar-check', route('admin.survei.index')],
            ['Transaksi', $transactionCount, 'bi-receipt', route('admin.transaksi.index')],
        ] as [$label, $value, $icon, $link])
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ $link }}" class="text-decoration-none text-dark">
                    <div class="card p-3 stat h-100">
                        <i class="bi {{ $icon }} fs-4 text-warning"></i>
                        <div class="h2 fw-bold my-1">{{ $value }}</div>
                        <div class="small muted">{{ $label }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="card p-4 mb-4">
        <h5 class="fw-bold mb-3">Menu Pengelolaan Cepat</h5>
        <div class="row g-2">
            <div class="col-6 col-md-4 col-lg-2 d-grid"><a href="{{ route('admin.properti.index') }}" class="btn btn-outline-dark btn-sm">Kelola Properti</a></div>
            <div class="col-6 col-md-4 col-lg-2 d-grid"><a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-dark btn-sm">Kelola Kategori</a></div>
            <div class="col-6 col-md-4 col-lg-2 d-grid"><a href="{{ route('admin.lokasi.index') }}" class="btn btn-outline-dark btn-sm">Kelola Lokasi</a></div>
            <div class="col-6 col-md-4 col-lg-2 d-grid"><a href="{{ route('admin.agen.index') }}" class="btn btn-outline-dark btn-sm">Kelola Agen</a></div>
            <div class="col-6 col-md-4 col-lg-2 d-grid"><a href="{{ route('admin.survei.index') }}" class="btn btn-outline-dark btn-sm">Kelola Survei</a></div>
            <div class="col-6 col-md-4 col-lg-2 d-grid"><a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-dark btn-sm">Kelola Transaksi</a></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Properti Terbaru</h5>
                    <a href="{{ route('admin.properti.index') }}" class="small">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Nama Properti</th><th>Lokasi</th><th>Harga</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                            @foreach($latest as $p)
                                <tr>
                                    <td>{{ $p->title }}</td>
                                    <td>{{ $p->location->city }}</td>
                                    <td>{{ $p->formatted_price }}</td>
                                    <td><span class="badge text-bg-success">{{ $p->status }}</span></td>
                                    <td class="text-end"><a href="{{ route('admin.properti.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Survei Terbaru</h5>
                    <a href="{{ route('admin.survei.index') }}" class="small">Kelola survei</a>
                </div>
                @forelse($recentInquiries as $inq)
                    <div class="border-bottom py-2">
                        <div class="fw-semibold">{{ $inq->property->title }}</div>
                        <div class="small muted">{{ $inq->user->name }} · {{ $inq->visit_date->format('d M Y') }} · <span class="badge text-bg-warning">{{ $inq->status }}</span></div>
                    </div>
                @empty
                    <p class="muted mb-0">Belum ada pengajuan survei.</p>
                @endforelse
            </div>
        </div>
    </div>
@else
    <div class="row g-3 mb-4">
        @foreach([
            ['Properti Tersedia', $availableCount, 'bi-house-check', route('home')],
            ['Favorit Saya', $favoriteCount, 'bi-heart', route('favorites.index')],
            ['Survei Saya', $myInquiryCount, 'bi-calendar-check', route('inquiries.index')],
            ['Transaksi Saya', $myTransactionCount, 'bi-receipt', route('reports.user')],
        ] as [$label, $value, $icon, $link])
            <div class="col-6 col-md-3">
                <a href="{{ $link }}" class="text-decoration-none text-dark">
                    <div class="card p-3 stat h-100">
                        <i class="bi {{ $icon }} fs-4 text-warning"></i>
                        <div class="h2 fw-bold my-1">{{ $value }}</div>
                        <div class="small muted">{{ $label }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Favorit Terbaru</h5>
                    <a href="{{ route('favorites.index') }}" class="small">Lihat semua</a>
                </div>
                @forelse($myFavorites as $fav)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <div class="fw-semibold">{{ $fav->property->title }}</div>
                            <div class="small muted">{{ $fav->property->location->city }} · {{ $fav->property->formatted_price }}</div>
                        </div>
                        <a href="{{ route('properties.show', $fav->property) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                    </div>
                @empty
                    <p class="muted mb-0">Belum ada properti yang disimpan ke favorit.</p>
                @endforelse
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Ringkasan Properti ({{ $userReport['total'] }} tersedia)</h5>
                    <a href="{{ route('reports.user') }}" class="small">Lihat ringkasan</a>
                </div>
                @foreach($userReport['records'] as $row)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <span>{{ $row['title'] }}</span>
                        <span class="fw-semibold text-warning">Rp {{ number_format($row['price'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
@endsection
