@extends('layouts.app')

@section('content')
    <h2>Niveaux</h2>
    <div class="no-print" style="margin-bottom:10px;">
        <a class="btn btn-primary" href="{{ route('levels.create') }}">Nouveau niveau</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Frais</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($levels as $l)
                <tr>
                    <td>{{ $l->name }}</td>
                    <td>{{ number_format($l->default_fee, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $l->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
