@extends('layouts.app')

@section('content')
    <h2>Nouveau niveau</h2>
    <form method="post" action="{{ route('levels.store') }}">
        @csrf
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div>
                <label>Nom</label>
                <input name="name" required value="{{ old('name') }}">
                @error('name')
                    <div class="badge">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label>Frais par défaut (FCFA)</label>
                <input name="default_fee" type="number" step="0.01" required value="{{ old('default_fee', 0) }}">
                @error('default_fee')
                    <div class="badge">{{ $message }}</div>
                @enderror
            </div>
            <div style="grid-column: 1 / -1;">
                <label>Description</label>
                <textarea name="description">{{ old('description') }}</textarea>
                @error('description')
                    <div class="badge">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div style="margin-top:12px;">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
@endsection
