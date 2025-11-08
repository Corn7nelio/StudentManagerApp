@extends('layouts.app')

@section('content')
    <h2>{{ $student->full_name }}</h2>
    <p>Email: {{ $student->email ?? '—' }} | Tél: {{ $student->phone ?? '—' }}</p>

    <h3>Inscriptions</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Niveau</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Frais</th>
                <th>Payé</th>
                <th>Restant</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($student->enrollments as $e)
                <tr>
                    <td>{{ $e->level->name }}</td>
                    <td>{{ $e->start_date->format('d/m/Y') }}</td>
                    <td>{{ $e->end_date->format('d/m/Y') }}</td>
                    <td>{{ number_format($e->fee_total, 0, ',', ' ') }} FCFA</td>
                    <td>{{ number_format($e->paid(), 0, ',', ' ') }} FCFA</td>
                    <td>{{ number_format($e->remaining(), 0, ',', ' ') }} FCFA</td>
                    <td><a class="btn btn-light" href="{{ route('enrollments.show', $e) }}">Détails</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucune inscription.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>Besoins</h3>
    <ul>
        @forelse($student->needs as $n)
            <li>{{ $n->content }} <span class="badge">{{ $n->created_at->format('d/m/Y') }}</span></li>
        @empty
            <li>Aucun besoin.</li>
        @endforelse
    </ul>
@endsection
