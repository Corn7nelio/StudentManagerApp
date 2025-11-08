@extends('layouts.app')

@section('content')
    <div>
        <h2>Reçu de paiement</h2>
        <p><strong>Académie:</strong> Académie de Langues</p>
        <p><strong>Date:</strong> {{ now()->format('d/m/Y H:i') }}</p>
        <hr>
        <p><strong>Étudiant:</strong> {{ $enrollment->student->full_name }}</p>
        <p><strong>Niveau:</strong> {{ $enrollment->level->name }}</p>
        <p><strong>Frais du module:</strong> {{ number_format($enrollment->fee_total, 0, ',', ' ') }} FCFA</p>
        <p><strong>Total payé:</strong> {{ number_format($enrollment->paid(), 0, ',', ' ') }} FCFA</p>
        <p><strong>Reste dû:</strong> {{ number_format($enrollment->remaining(), 0, ',', ' ') }} FCFA</p>
        <hr>
        <h3>Détails des paiements</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Réf.</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($enrollment->payments as $p)
                    <tr>
                        <td>{{ $p->paid_at->format('d/m/Y') }}</td>
                        <td>{{ number_format($p->amount, 0, ',', ' ') }} FCFA</td>
                        <td>{{ $p->reference }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="no-print" style="margin-top:10px;">
            <button class="btn btn-primary" onclick="window.print()">Imprimer</button>
        </div>
    </div>
@endsection
