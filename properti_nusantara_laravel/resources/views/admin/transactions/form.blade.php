@extends('layouts.app')
@section('title', ($transaction->exists ? 'Edit' : 'Tambah') . ' Transaksi · PropertiKu')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold mb-0">{{ $transaction->exists ? 'Edit' : 'Tambah' }} Transaksi</h2>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>
            <form method="POST" action="{{ $transaction->exists ? route('admin.transaksi.update', $transaction) : route('admin.transaksi.store') }}">
                @csrf
                @if($transaction->exists) @method('PUT') @endif

                <div class="mb-3">
                    <label class="form-label">Properti</label>
                    <select class="form-select" name="property_id" required>
                        @foreach($properties as $p)
                            <option value="{{ $p->id }}" @selected(old('property_id', $transaction->property_id) == $p->id)>
                                {{ $p->title }} ({{ ucfirst($p->status) }} · {{ $p->formatted_price }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pembeli / Penyewa</label>
                    <select class="form-select" name="user_id" required>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" @selected(old('user_id', $transaction->user_id) == $u->id)>
                                {{ $u->name }} ({{ $u->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Jumlah (Rp)</label>
                        <input class="form-control" name="amount" type="number" min="1" value="{{ old('amount', $transaction->amount) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal</label>
                        <input class="form-control" name="transaction_date" type="date" value="{{ old('transaction_date', optional($transaction->transaction_date)->format('Y-m-d') ?: date('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        @foreach(['proses', 'selesai', 'batal'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $transaction->status ?? 'proses') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <small class="muted">Jika status diubah menjadi <b>selesai</b>, status properti akan otomatis berubah menjadi terjual/disewa.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea class="form-control" name="notes" rows="3" placeholder="Catatan transaksi">{{ old('notes', $transaction->notes) }}</textarea>
                </div>

                <button type="submit" class="btn btn-gold px-4">Simpan Transaksi</button>
            </form>
        </div>
    </div>
</div>
@endsection
