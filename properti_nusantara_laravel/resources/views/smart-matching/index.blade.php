@extends('layouts.app')
@section('title', 'Smart Matching · PropertiKu')
@section('content')
@php
    $placeholderSvg = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450"><rect width="800" height="450" fill="#173d5b"/><path d="M160 320 L400 140 L640 320 Z" fill="#d9a441" opacity="0.85"/><rect x="230" y="265" width="340" height="125" rx="8" fill="#10243a"/><text x="400" y="425" font-family="sans-serif" font-size="22" fill="#e2e8f0" text-anchor="middle">PropertiKu Smart Matching</text></svg>');
@endphp

<div class="card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <span class="text-uppercase small fw-bold text-warning">Rekomendasi Berbasis Database</span>
            <h2 class="fw-bold mb-1"><i class="bi bi-stars text-warning me-2"></i>Smart Matching Properti</h2>
            <p class="muted mb-0">Masukkan preferensi Anda untuk menghitung skor kecocokan seluruh properti tersedia secara otomatis.</p>
        </div>
    </div>

    @if($errorMessage)
        <div class="alert alert-danger">{{ $errorMessage }}</div>
    @endif

    <form method="GET" action="{{ route('smart-matching.index') }}" class="row g-3">
        <div class="col-12 col-md-3">
            <label class="form-label small fw-semibold">Budget Minimal (Rp)</label>
            <input class="form-control" type="number" min="0" step="1000000" name="min_budget" value="{{ $criteria['min_budget'] ?? '' }}" placeholder="Contoh: 500000000">
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label small fw-semibold">Budget Maksimal (Rp)</label>
            <input class="form-control" type="number" min="1" step="1000000" name="max_budget" value="{{ $criteria['max_budget'] ?? '' }}" placeholder="Contoh: 1500000000">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold">Kota</label>
            <select class="form-select" name="city">
                <option value="">Semua kota</option>
                @foreach($cities as $city)
                    <option value="{{ $city }}" @selected(($criteria['city'] ?? '') === $city)>{{ $city }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold">Jenis</label>
            <select class="form-select" name="type">
                <option value="">Dijual &amp; Disewa</option>
                <option value="dijual" @selected(($criteria['type'] ?? '') === 'dijual')>Dijual</option>
                <option value="disewa" @selected(($criteria['type'] ?? '') === 'disewa')>Disewa</option>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold">Kategori</label>
            <select class="form-select" name="category_id">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(($criteria['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold">Min. Kamar Tidur</label>
            <input class="form-control" type="number" min="0" name="min_bedrooms" value="{{ $criteria['min_bedrooms'] ?? '' }}" placeholder="Contoh: 3">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold">Min. Kamar Mandi</label>
            <input class="form-control" type="number" min="0" name="min_bathrooms" value="{{ $criteria['min_bathrooms'] ?? '' }}" placeholder="Contoh: 2">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold">Min. Luas (m²)</label>
            <input class="form-control" type="number" min="1" step="1" name="min_area" value="{{ $criteria['min_area'] ?? '' }}" placeholder="Contoh: 100">
        </div>
        <div class="col-12 d-flex flex-wrap gap-2 justify-content-end">
            <a href="{{ route('smart-matching.index') }}" class="btn btn-outline-secondary">Reset</a>
            <button type="submit" class="btn btn-gold px-4">
                <i class="bi bi-magic me-1"></i>Hitung Rekomendasi
            </button>
        </div>
    </form>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="fw-bold mb-0">
        {{ $result['has_criteria'] ? 'Hasil Peringkat Smart Matching' : 'Rekomendasi Properti Terbaik' }}
    </h4>
    <span class="small muted">Mengevaluasi {{ $result['total_candidates'] }} properti tersedia dari database</span>
</div>

<div class="row g-4">
    @forelse($result['recommendations'] as $item)
        @php $property = $item['property']; @endphp
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 overflow-hidden">
                <img class="property-img w-100" src="{{ $property->image_url ?: $placeholderSvg }}" onerror="this.src='{{ $placeholderSvg }}'" alt="{{ $property->title }}">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge {{ $item['badge_class'] }} fs-6">{{ $item['score'] }}% · {{ $item['label'] }}</span>
                        <span class="small muted">{{ $property->location->city }}</span>
                    </div>
                    <div class="progress mb-3" style="height: 6px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $item['score'] }}%" aria-valuenow="{{ $item['score'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $property->title }}</h5>
                    <h5 class="text-warning fw-bold mb-2">{{ $property->formatted_price }}</h5>
                    <div class="small muted mb-2">
                        @if($property->type === 'dijual')
                            Estimasi KPR: <strong>Rp {{ number_format($item['monthly_estimate'], 0, ',', '.') }}/bln</strong>
                        @else
                            Biaya sewa: <strong>{{ $property->formatted_price }}</strong>
                        @endif
                    </div>

                    @if(!empty($item['reasons']))
                        <ul class="small list-unstyled mb-2 text-success flex-grow-1">
                            @foreach($item['reasons'] as $reason)
                                <li><i class="bi bi-check-circle-fill me-1"></i>{{ $reason }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if(!empty($item['notes']))
                        <ul class="small list-unstyled mb-3 text-muted">
                            @foreach($item['notes'] as $note)
                                <li><i class="bi bi-info-circle me-1"></i>{{ $note }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <a href="{{ route('properties.show', $property) }}" class="btn btn-outline-dark w-100 mt-auto">
                        Lihat Detail &amp; Ajukan Survei
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-5 text-center muted">Belum ada properti tersedia di database untuk dievaluasi.</div>
        </div>
    @endforelse
</div>
@endsection

