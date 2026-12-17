@extends('layouts.app')
@section('title', $title . ' · PropertiKu')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold mb-0">{{ $title }}</h2>
                <a href="{{ $backRoute }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>
            <form method="POST" action="{{ $action }}">
                @csrf
                @if($record->exists) @method('PUT') @endif
                @foreach($fields as $name => $meta)
                    <div class="mb-3">
                        <label class="form-label" for="field_{{ $name }}">{{ $meta['label'] }}</label>
                        @if(($meta['type'] ?? 'text') === 'textarea')
                            <textarea id="field_{{ $name }}" class="form-control" name="{{ $name }}" rows="3" {{ !empty($meta['required']) ? 'required' : '' }}>{{ old($name, $record->$name) }}</textarea>
                        @else
                            <input id="field_{{ $name }}" class="form-control" type="{{ $meta['type'] ?? 'text' }}" name="{{ $name }}" value="{{ old($name, $record->$name) }}" {{ !empty($meta['required']) ? 'required' : '' }}>
                        @endif
                    </div>
                @endforeach
                <button type="submit" class="btn btn-gold px-4">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
