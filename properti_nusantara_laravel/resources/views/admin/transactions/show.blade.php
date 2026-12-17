@extends('layouts.app')
@section('title', 'Detail Transaksi · PropertiKu')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="small muted">Kode Transaksi: <code>{{ $transaction->transaction_code ?? '-' }}</code></span>
                    <h2 class="fw-bold mb-0">Detail Transaksi</h2>
                </div>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>
            <div class="border-top pt-3">
                <p class="mb-1"><strong>Properti:</strong> {{ $transaction->property->title }} ({{ $transaction->property->location->city }})</p>
                <p class="mb-1"><strong>Kategori:</strong> {{ $transaction->property->category->name }}</p>
                <p class="mb-1"><strong>Pembeli / Penyewa:</strong> {{ $transaction->user->name }} ({{ $transaction->user->email }})</p>
                <p class="mb-1"><strong>Tanggal:</strong> {{ $transaction->transaction_date->format('d M Y') }}</p>
                <p class="mb-3"><strong>Status:</strong> <span class="badge text-bg-info">{{ ucfirst($transaction->status) }}</span></p>
                <h3 class="text-warning fw-bold">{{ $transaction->formatted_amount }}</h3>
                @if($transaction->notes)
                    <div class="bg-light p-3 rounded-3 mt-3">
                        <div class="small fw-semibold">Catatan:</div>
                        <div class="muted">{{ $transaction->notes }}</div>
                    </div>
                @endif
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="{{ route('admin.transaksi.edit', $transaction) }}" class="btn btn-outline-primary btn-sm">Edit Transaksi</a>
            </div>
        </div>
    </div>
</div>
@endsection
