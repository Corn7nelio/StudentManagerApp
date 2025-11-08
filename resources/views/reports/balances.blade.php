@extends('layouts.app')

@section('content')
    <h2>Inscriptions non soldées — Soldes restants</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Niveau</th>
                <th>Frais</th>
                <th>Payé</th>
                <th>Restant</th>
                <th>Fin de module</th>
            </tr>
        </thead>
        <tbody>
            @forelse($enrollments as $e)
                <tr>
                    <td>{{ $e->student->full_name }}</td>
                    <td>{{ $e->level->name }}</td>
                    <td>{{ number_format($e->fee_total, 0, ',', ' ') }} FCFA</td>
                    <td>{{ number_format($e->paid(), 0, ',', ' ') }} FCFA</td>
                    <td><strong>{{ number_format($e->remaining(), 0, ',', ' ') }} FCFA</strong></td>
                    <td>{{ $e->end_date->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tout est soldé, bravo 👌</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
