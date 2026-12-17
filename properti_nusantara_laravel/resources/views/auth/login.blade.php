@extends('layouts.app')
@section('title', 'Masuk · PropertiKu')
@section('content')
<div class="row justify-content-center py-4 py-md-5">
    <div class="col-md-7 col-lg-5">
        <div class="card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="display-6 text-warning"><i class="bi bi-house-door"></i></div>
                <h2 class="fw-bold">Selamat Datang</h2>
                <p class="muted mb-0">Masuk ke akun PropertiKu / Properti Nusantara</p>
            </div>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" class="form-control" type="password" name="password" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label for="remember" class="form-check-label">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-gold w-100 py-2">Masuk</button>
            </form>
            <div class="text-center mt-3">
                <small class="muted">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></small>
            </div>
            <hr>
            <div class="small muted">
                <div class="fw-semibold mb-1">Akun Demo:</div>
                <div>Admin: <code>admin@properti.test</code> / <code>password</code></div>
                <div>User: <code>user@properti.test</code> / <code>password</code></div>
            </div>
        </div>
    </div>
</div>
@endsection
