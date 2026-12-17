@extends('layouts.app')
@section('title', ($property->exists ? 'Edit' : 'Tambah') . ' Properti · PropertiKu')
@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">{{ $property->exists ? 'Edit' : 'Tambah' }} Properti</h2>
        <a href="{{ route('admin.properti.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <form method="POST" action="{{ $property->exists ? route('admin.properti.update', $property) : route('admin.properti.store') }}">
        @csrf
        @if($property->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Judul properti</label>
                <input class="form-control" name="title" value="{{ old('title', $property->title) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Harga (Rp)</label>
                <input class="form-control" type="number" min="1" name="price" value="{{ old('price', $property->price) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="description" rows="4" required>{{ old('description', $property->description) }}</textarea>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label">Jenis</label>
                <select class="form-select" name="type">
                    <option value="dijual" @selected(old('type', $property->type) === 'dijual')>Dijual</option>
                    <option value="disewa" @selected(old('type', $property->type) === 'disewa')>Disewa</option>
                </select>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    @foreach(['tersedia', 'terjual', 'disewa'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $property->status) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">URL gambar (opsional)</label>
                <input class="form-control" type="url" name="image_url" value="{{ old('image_url', $property->image_url) }}">
            </div>
            <div class="col-4 col-md-4">
                <label class="form-label">Kamar tidur</label>
                <input class="form-control" type="number" name="bedrooms" min="0" value="{{ old('bedrooms', $property->bedrooms) }}">
            </div>
            <div class="col-4 col-md-4">
                <label class="form-label">Kamar mandi</label>
                <input class="form-control" type="number" name="bathrooms" min="0" value="{{ old('bathrooms', $property->bathrooms) }}">
            </div>
            <div class="col-4 col-md-4">
                <label class="form-label">Luas (m²)</label>
                <input class="form-control" type="number" step="0.01" name="area" min="1" value="{{ old('area', $property->area) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select class="form-select" name="category_id" required>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $property->category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Lokasi</label>
                <select class="form-select" name="location_id" required>
                    @foreach($locations as $l)
                        <option value="{{ $l->id }}" @selected(old('location_id', $property->location_id) == $l->id)>{{ $l->city }}, {{ $l->province }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-gold mt-4 px-4">Simpan Properti</button>
    </form>
</div>
@endsection
