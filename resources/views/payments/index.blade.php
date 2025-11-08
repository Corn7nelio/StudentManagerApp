@extends('layouts.app')

@section('content')
    <h2>Tous les paiements</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Étudiant</th>
                <th>Niveau</th>
                <th>Montant</th>
                <th>Réf.</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments as $p)
                <tr>
                    <td>{{ $p->paid_at->format('d/m/Y') }}</td>
                    <td>{{ $p->enrollment->student->full_name }}</td>
                    <td>{{ $p->enrollment->level->name }}</td>
                    <td>{{ number_format($p->amount, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $p->reference }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $payments->links() }}
@endsection
