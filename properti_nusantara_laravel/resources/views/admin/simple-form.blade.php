@extends('layouts.app')
@section('title', $title . ' · PropertiKu')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold mb-0">{{ $title }}</h2>
                @if(isset($backRoute))
                    <a href="{{ $backRoute }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                @endif
            </div>
            <form method="POST" action="{{ $action }}">
                @csrf
                @if(isset($method)) @method($method) @endif

                @foreach($fields as $field)
                    <div class="mb-3">
                        <label class="form-label text-capitalize" for="f_{{ $field }}">{{ $field }}</label>
                        <input id="f_{{ $field }}" class="form-control" name="{{ $field }}" value="{{ old($field, $record->$field ?? '') }}" {{ in_array($field, ['name', 'email']) ? 'required' : '' }}>
                    </div>
                @endforeach

                @if(!empty($showRole))
                    <div class="mb-3">
                        <label class="form-label" for="f_role">Role</label>
                        <select id="f_role" class="form-select" name="role">
                            <option value="user" @selected(old('role', $record->role ?? 'user') === 'user')>User</option>
                            <option value="admin" @selected(old('role', $record->role ?? '') === 'admin')>Admin</option>
                        </select>
                    </div>
                @endif

                @if(!empty($showPassword))
                    <div class="mb-3">
                        <label class="form-label" for="f_password">Password {{ isset($record->id) ? '(kosongkan jika tidak diubah)' : '(default: password)' }}</label>
                        <input id="f_password" class="form-control" type="password" name="password" minlength="6">
                    </div>
                @endif

                <button type="submit" class="btn btn-gold px-4">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
