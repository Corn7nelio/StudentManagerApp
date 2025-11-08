@extends('layouts.app')

@section('content')
    <h2>Étudiants</h2>
    <div class="no-print" style="margin-bottom:10px;">
        <a class="btn btn-primary" href="{{ route('students.create') }}">Nouvel étudiant</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $s)
                <tr>
                    <td>{{ $s->full_name }}</td>
                    <td>{{ $s->email }}</td>
                    <td>{{ $s->phone }}</td>
                    <td><a class="btn btn-light" href="{{ route('students.show', $s) }}">Voir</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $students->links() }}
@endsection
