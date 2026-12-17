@extends('layouts.app')
@section('title', 'Cari Properti · PropertiKu')
@section('content')
@php
    $placeholderSvg = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450"><rect width="800" height="450" fill="#173d5b"/><circle cx="670" cy="90" r="65" fill="#d9a441" opacity="0.25"/><path d="M160 320 L400 140 L640 320 Z" fill="#d9a441" opacity="0.85"/><rect x="230" y="265" width="340" height="125" rx="8" fill="#10243a"/><rect x="365" y="310" width="70" height="80" rx="4" fill="#d9a441"/><text x="400" y="425" font-family="sans-serif" font-size="22" fill="#e2e8f0" text-anchor="middle">PropertiKu · Nusantara</text></svg>');
@endphp

<section class="hero mb-4 mb-md-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge text-bg-warning mb-3">TEMUKAN PROPERTI IMPIAN</span>
            <h1 class="display-5 fw-bold">Temukan tempat terbaik untuk memulai cerita baru.</h1>
            <p class="lead text-white-50 mb-3">Jelajahi pilihan rumah, villa, apartemen, dan ruko terbaik atau gunakan Smart Matching untuk rekomendasi cerdas sesuai anggaran Anda.</p>
            <a href="{{ route('smart-matching.index') }}" class="btn btn-outline-warning btn-sm px-3">
                <i class="bi bi-stars me-1"></i>Coba Smart Matching
            </a>
        </div>
    </div>

    <form class="row g-2 bg-white p-3 rounded-4 mt-4 text-dark" method="GET" action="{{ route('home') }}">
        <div class="col-12 col-md-4">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari nama, deskripsi, atau kode...">
        </div>
        <div class="col-6 col-md-2">
            <select class="form-select" name="city">
                <option value="">Semua kota</option>
                @foreach($cities as $city)
                    <option value="{{ $city }}" @selected(request('city') == $city)>{{ $city }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select class="form-select" name="category_id">
                <option value="">Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select class="form-select" name="type">
                <option value="">Jual / Sewa</option>
                <option value="dijual" @selected(request('type') === 'dijual')>Dijual</option>
                <option value="disewa" @selected(request('type') === 'disewa')>Disewa</option>
            </select>
        </div>
        <div class="col-6 col-md-2 d-grid">
            <button type="submit" class="btn btn-gold"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
    </form>
</section>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <span class="text-uppercase small fw-bold text-warning">Pilihan terbaik</span>
        <h2 class="fw-bold mb-0">Properti Tersedia</h2>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="muted small">{{ $properties->total() }} properti ditemukan</span>
        @if(request()->hasAny(['q', 'city', 'type', 'category_id', 'max_price', 'min_price']))
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">Reset Filter</a>
        @endif
    </div>
</div>

<div class="row g-4">
    @forelse($properties as $property)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 overflow-hidden">
                <img class="property-img w-100" src="{{ $property->image_url ?: $placeholderSvg }}" onerror="this.src='{{ $placeholderSvg }}'" alt="Foto {{ $property->title }}">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <span class="badge text-bg-light border">{{ ucfirst($property->type) }} · {{ $property->category->name }}</span>
                        <span class="small muted">{{ $property->location->city }}</span>
                    </div>
                    <h5 class="fw-bold mt-3 mb-1">{{ $property->title }}</h5>
                    @if($property->code)
                        <div class="small muted mb-2">Kode: <code>{{ $property->code }}</code></div>
                    @endif
                    <h5 class="text-warning fw-bold">{{ $property->formatted_price }}</h5>
                    <p class="muted small mb-3 flex-grow-1">{{ Str::limit($property->description, 95) }}</p>
                    <div class="d-flex flex-wrap gap-3 small muted mb-3">
                        <span><i class="bi bi-door-closed"></i> {{ $property->bedrooms ?? '-' }} KT</span>
                        <span><i class="bi bi-droplet"></i> {{ $property->bathrooms ?? '-' }} KM</span>
                        <span><i class="bi bi-rulers"></i> {{ $property->area ?? '-' }} m²</span>
                    </div>
                    <a href="{{ route('properties.show', $property) }}" class="btn btn-outline-dark w-100">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-5 text-center">
                <p class="mb-3 muted">Belum ada properti yang sesuai dengan filter pencarian Anda.</p>
                <div>
                    <a href="{{ route('smart-matching.index') }}" class="btn btn-gold">Gunakan Smart Matching</a>
                </div>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $properties->links() }}
</div>
@endsection
