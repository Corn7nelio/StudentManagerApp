<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Académie de Langues</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
        }

        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid #111827;
            text-decoration: none;
        }

        .btn-primary {
            background: #111827;
            color: #fff;
        }

        .btn-light {
            background: #fff;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 8px;
            text-align: left;
        }

        .badge {
            padding: 2px 8px;
            border-radius: 999px;
            background: #f3f4f6;
        }

        .flash {
            background: #ecfdf5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .card {
                border: none;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="no-print" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px;">
            <a class="btn btn-light" href="{{ route('students.index') }}">Étudiants</a>
            <a class="btn btn-light" href="{{ route('levels.index') }}">Niveaux</a>
            <a class="btn btn-light" href="{{ route('enrollments.create') }}">Nouvelle inscription</a>
            <a class="btn btn-light" href="{{ route('payments.index') }}">Paiements</a>
            <a class="btn btn-light" href="{{ route('needs.index') }}">Besoins</a>
            <a class="btn btn-primary" href="{{ route('reports.levels') }}">Rapport par niveau</a>
            <a class="btn btn-primary" href="{{ route('reports.balances') }}">Soldes restants</a>
        </div>

        @if (session('ok'))
            <div class="flash no-print">{{ session('ok') }}</div>
        @endif

        <div class="card">
            @yield('content')
        </div>
    </div>
</body>

</html>
