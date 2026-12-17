@extends('layouts.app')
@section('title', $property->title . ' · PropertiKu')
@section('content')
@php
    $placeholderSvg = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="1000" height="540" viewBox="0 0 1000 540"><rect width="1000" height="540" fill="#173d5b"/><circle cx="840" cy="110" r="80" fill="#d9a441" opacity="0.25"/><path d="M220 390 L500 170 L780 390 Z" fill="#d9a441" opacity="0.85"/><rect x="300" y="320" width="400" height="150" rx="10" fill="#10243a"/><rect x="460" y="375" width="80" height="95" rx="4" fill="#d9a441"/><text x="500" y="510" font-family="sans-serif" font-size="24" fill="#e2e8f0" text-anchor="middle">PropertiKu · Nusantara</text></svg>');
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('home') }}" class="text-decoration-none muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke katalog</a>
    @if($property->code)
        <span class="badge text-bg-light border">Kode: {{ $property->code }}</span>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <img class="w-100 rounded-4 shadow-sm" style="max-height:460px;object-fit:cover" src="{{ $property->image_url ?: $placeholderSvg }}" onerror="this.src='{{ $placeholderSvg }}'" alt="{{ $property->title }}">

        <div class="card p-4 mt-4">
            <h4 class="fw-bold mb-2">Deskripsi Properti</h4>
            <p class="muted mb-0" style="line-height: 1.7;">{{ $property->description }}</p>
        </div>

        <div class="card p-4 mt-4" id="simulasi-kpr">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold mb-0"><i class="bi bi-calculator text-warning me-2"></i>Simulasi Estimasi Cicilan (KPR)</h4>
                    <small class="muted">Dihitung oleh <code>InstallmentCalculator</code></small>
                </div>
            </div>

            @if($simulationError)
                <div class="alert alert-warning py-2">{{ $simulationError }}</div>
            @endif

            <form method="GET" action="{{ route('properties.show', $property) }}#simulasi-kpr" class="row g-2 mb-4">
                <div class="col-12 col-sm-4">
                    <label class="form-label small fw-semibold">Uang Muka / DP (%)</label>
                    <input class="form-control" type="number" step="1" min="0" max="99" name="dp" value="{{ request('dp', $simulation['down_payment_percent']) }}">
                </div>
                <div class="col-6 col-sm-4">
                    <label class="form-label small fw-semibold">Bunga / Tahun (%)</label>
                    <input class="form-control" type="number" step="0.1" min="0" max="30" name="rate" value="{{ request('rate', $simulation['annual_rate']) }}">
                </div>
                <div class="col-6 col-sm-4">
                    <label class="form-label small fw-semibold">Tenor (Tahun)</label>
                    <input class="form-control" type="number" min="1" max="35" name="years" value="{{ request('years', $simulation['years']) }}">
                </div>
                <div class="col-12 d-grid d-sm-flex justify-content-sm-end mt-2">
                    <button type="submit" class="btn btn-outline-dark btn-sm px-4">Hitung Ulang Cicilan</button>
                </div>
            </form>

            <div class="row g-3 text-center">
                <div class="col-12 col-md-4">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="small muted">Estimasi Cicilan / Bulan</div>
                        <div class="h5 fw-bold text-warning mb-0">Rp {{ number_format($simulation['monthly_installment'], 0, ',', '.') }}</div>
                        <div class="small muted">{{ $simulation['months'] }} bulan</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="small muted">Uang Muka ({{ $simulation['down_payment_percent'] }}%)</div>
                        <div class="fw-bold">Rp {{ number_format($simulation['down_payment'], 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="small muted">Pokok Pinjaman</div>
                        <div class="fw-bold">Rp {{ number_format($simulation['principal'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <span class="badge text-bg-warning">{{ ucfirst($property->type) }}</span>
                <span class="badge {{ $property->status === 'tersedia' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($property->status) }}</span>
            </div>
            <h2 class="fw-bold mt-3">{{ $property->title }}</h2>
            <h3 class="text-warning fw-bold">{{ $property->formatted_price }}</h3>
            <p class="muted"><i class="bi bi-geo-alt me-1"></i>{{ $property->location->address ? $property->location->address . ', ' : '' }}{{ $property->location->city }}, {{ $property->location->province }}</p>
            <hr>
            <div class="row text-center g-2">
                <div class="col-4">
                    <b>{{ $property->bedrooms ?? '-' }}</b>
                    <div class="small muted">Kamar tidur</div>
                </div>
                <div class="col-4">
                    <b>{{ $property->bathrooms ?? '-' }}</b>
                    <div class="small muted">Kamar mandi</div>
                </div>
                <div class="col-4">
                    <b>{{ $property->area ?? '-' }} m²</b>
                    <div class="small muted">Luas</div>
                </div>
            </div>
            <hr>
            <div class="small muted mb-3">
                <div>Kategori: <strong>{{ $property->category->name }}</strong></div>
                <div>Agen: <strong>{{ $property->agent->name }}</strong> @if($property->agent->phone) ({{ $property->agent->phone }}) @endif</div>
            </div>

            @auth
                <form method="POST" action="{{ route('favorites.toggle', $property) }}" class="mb-3">
                    @csrf
                    <button type="submit" class="btn {{ $isFavorited ? 'btn-warning' : 'btn-outline-warning' }} w-100">
                        <i class="bi {{ $isFavorited ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                        {{ $isFavorited ? 'Tersimpan di Favorit (Klik untuk Hapus)' : 'Simpan ke Favorit' }}
                    </button>
                </form>

                @if($property->status === 'tersedia')
                    <h5 class="fw-bold mt-2">Ajukan Jadwal Survei</h5>
                    <form method="POST" action="{{ route('inquiries.store', $property) }}">
                        @csrf
                        <label class="form-label small" for="visit_date">Tanggal kunjungan</label>
                        <input id="visit_date" class="form-control mb-2" type="date" name="visit_date" min="{{ date('Y-m-d') }}" value="{{ old('visit_date', date('Y-m-d')) }}" required>
                        <label class="form-label small" for="message">Pesan tambahan (opsional)</label>
                        <textarea id="message" class="form-control mb-3" name="message" rows="3" placeholder="Contoh: Mohon jadwalkan survei pukul 10.00 WIB">{{ old('message') }}</textarea>
                        <button type="submit" class="btn btn-gold w-100">Kirim Pengajuan Survei</button>
                    </form>
                @else
                    <div class="alert alert-secondary mb-0">Properti ini berstatus {{ $property->status }} dan tidak tersedia untuk survei.</div>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-gold w-100">Masuk untuk Favorit &amp; Ajukan Survei</a>
            @endauth
        </div>
    </div>
</div>
@endsection
