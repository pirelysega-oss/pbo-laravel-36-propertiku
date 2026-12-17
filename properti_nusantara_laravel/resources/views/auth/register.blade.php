@extends('layouts.app')
@section('title', 'Daftar Akun · PropertiKu')
@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="display-6 text-warning"><i class="bi bi-person-plus"></i></div>
                <h2 class="fw-bold">Buat Akun Baru</h2>
                <p class="muted mb-0">Daftar untuk menyimpan favorit dan mengajukan survei</p>
            </div>
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="phone">No. HP / WhatsApp (opsional)</label>
                    <input id="phone" class="form-control" type="text" name="phone" value="{{ old('phone') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" class="form-control" type="password" name="password" minlength="6" required>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-gold w-100 py-2">Daftar Sekarang</button>
            </form>
            <div class="text-center mt-3">
                <small class="muted">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></small>
            </div>
        </div>
    </div>
</div>
@endsection

