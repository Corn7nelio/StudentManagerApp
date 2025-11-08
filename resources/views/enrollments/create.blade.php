@extends('layouts.app')

@section('content')
    <h2>Nouvelle inscription</h2>
    <form method="post" action="{{ route('enrollments.store') }}">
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
            <div>
                <label>Niveau</label>
                <select name="level_id" id="level_id" required>
                    <option value="">-- choisir --</option>
                    @foreach ($levels as $l)
                        <option value="{{ $l->id }}" data-fee="{{ $l->default_fee }}">{{ $l->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Date de début</label>
                <input type="date" name="start_date" required>
            </div>
            <div>
                <label>Date de fin</label>
                <input type="date" name="end_date" required>
            </div>
            <div>
                <label>Frais du module (FCFA)</label>
                <input type="number" step="0.01" name="fee_total" id="fee_total" required>
            </div>
            <div>
                <label>Paiement initial (optionnel)</label>
                <input type="number" step="0.01" name="initial_payment">
            </div>
            <div>
                <label>Date paiement initial</label>
                <input type="date" name="initial_paid_at">
            </div>
            <div>
                <label>Référence</label>
                <input name="reference">
            </div>
            <div style="grid-column:1 / -1;">
                <label>Notes</label>
                <textarea name="notes"></textarea>
            </div>
        </div>
        <div style="margin-top:12px;">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>

    <script>
        document.getElementById('level_id').addEventListener('change', function() {
            const fee = this.selectedOptions[0]?.getAttribute('data-fee');
            if (fee) document.getElementById('fee_total').value = fee;
        });
    </script>
@endsection
