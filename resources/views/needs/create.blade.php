@extends('layouts.app')

@section('content')
    <h2>Nouveau besoin</h2>
    <form method="post" action="{{ route('needs.store') }}">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label>Étudiant</label>
                <select name="student_id" required>
                    <option value="">-- choisir --</option>
                    @foreach ($students as $s)
                        <option value="{{ $s->id }}">{{ $s->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="grid-column:1 / -1;">
                <label>Besoin</label>
                <textarea name="content" required></textarea>
            </div>
        </div>
        <div style="margin-top:12px;">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
@endsection
