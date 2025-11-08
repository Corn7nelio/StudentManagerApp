{{-- @extends('layouts.app')

@section('content')
<h2>Besoins des étudiants</h2>
<table class="table">
  <thead><tr><th>Date</th><th>Étudiant</th><th>Contenu</th></tr></thead>
  <tbody>
  @foreach($needs as $n)
    <tr>
      <td>{{ $n->created_at->format('d/m/Y') }}</td>
      <td>{{ $n->student->full_name }}</td>
      <td>{{ $n->content }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $needs->links() }}
@endsection --}}

@extends('layouts.app')

@section('content')
<h2>Rapport — Cumul des paiements par niveau</h2>

<table class="table">
    <thead>
        <tr>
            <th>Niveau</th>
            <th># Inscriptions</th>
            <th>Total payé</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rows as $r)
            <tr>
                <td>{{ $r->name }}</td>
                <td>{{ $r->enrollments_count }}</td>
                <td>{{ number_format($r->total_paid, 0, ',', ' ') }} FCFA</td>
            </tr>
        @empty
            <tr>
                <td colspan="3">Aucune donnée disponible.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection

