@extends('layouts.app')
@section('title', 'Favorit Saya · PropertiKu')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="small text-uppercase text-warning fw-bold">Koleksi Pribadi</span>
        <h2 class="fw-bold mb-0">Properti Favorit Saya</h2>
    </div>
    <a href="{{ route('home') }}" class="btn btn-outline-dark btn-sm">Jelajahi Katalog</a>
</div>

<div class="row g-4">
    @forelse($favorites as $favorite)
        @php $property = $favorite->property; @endphp
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 p-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge text-bg-light border">{{ $property->category->name }}</span>
                    <span class="small muted">{{ $property->location->city }}</span>
                </div>
                <h5 class="fw-bold">{{ $property->title }}</h5>
                <h5 class="text-warning fw-bold">{{ $property->formatted_price }}</h5>
                <p class="small muted flex-grow-1">{{ Str::limit($property->description, 90) }}</p>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('properties.show', $property) }}" class="btn btn-outline-dark btn-sm flex-grow-1">Detail</a>
                    <form method="POST" action="{{ route('favorites.toggle', $property) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-5 text-center">
                <p class="muted mb-3">Anda belum memiliki properti favorit.</p>
                <div><a href="{{ route('home') }}" class="btn btn-gold">Cari Properti Sekarang</a></div>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $favorites->links() }}</div>
@endsection

