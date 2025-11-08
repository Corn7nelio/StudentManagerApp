@extends('layouts.app')

@section('content')
    <h2>Besoins des étudiants</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Étudiant</th>
                <th>Contenu</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($needs as $n)
                <tr>
                    <td>{{ $n->created_at->format('d/m/Y') }}</td>
                    <td>{{ $n->student->full_name }}</td>
                    <td>{{ $n->content }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br />
    <a class="btn btn-primary" href="{{ route('needs.create') }}">Enregistrer un besoin</a>
    <br />
    {{ $needs->links() }}
@endsection

