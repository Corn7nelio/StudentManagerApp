@extends('layouts.app')

@section('content')
    <h2>Nouvel étudiant</h2>
    <form method="post" action="{{ route('students.store') }}">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label>Prénom</label>
                <input name="first_name" class="form" required value="{{ old('first_name') }}">
                @error('first_name')
                    <div class="badge">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label>Nom</label>
                <input name="last_name" class="form" required value="{{ old('last_name') }}">
                @error('last_name')
                    <div class="badge">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label>Email</label>
                <input name="email" type="email" value="{{ old('email') }}">
                @error('email')
                    <div class="badge">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label>Téléphone</label>
                <input name="phone" value="{{ old('phone') }}">
                @error('phone')
                    <div class="badge">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div style="margin-top:12px;">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
@endsection
