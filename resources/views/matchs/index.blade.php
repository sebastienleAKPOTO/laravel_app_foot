<style>
    
body {
    background: #f6f8fa;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

h1 {
    color: #1976d2;
    text-align: center;
    margin-top: 32px;
    margin-bottom: 28px;
    font-size: 2.1rem;
    letter-spacing: 1px;
}

.btn-success {
    display: inline-block;
    background: #43a047;
    color: #fff !important;
    padding: 10px 22px;
    border-radius: 6px;
    font-weight: bold;
    font-size: 16px;
    box-shadow: 0 2px 6px rgba(67,160,71,0.08);
    transition: background 0.2s;
    text-align: center;
    text-decoration: none;
    margin: 0 auto 18px auto;
    display: flex;
    align-items: center;
    gap: 8px;
    border: none;
    cursor: pointer;
}
.btn-success:hover {
    background: #2e7031;
    text-decoration: none;
}

.mb-3 {
    margin-bottom: 18px;
}

table {
    margin: 0 auto 40px auto;
    border-collapse: collapse;
    width: 90%;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    font-size: 1.08rem;
}

th, td {
    padding: 14px 18px;
    text-align: center;
}

th {
    background: #1976d2;
    color: #fff;
    font-weight: 600;
    letter-spacing: 0.5px;
}

tr:nth-child(even) {
    background: #f0f4f8;
}

tr:hover {
    background: #e3f2fd;
    transition: background 0.2s;
}

@media (max-width: 700px) {
    table, th, td {
        font-size: 0.98rem;
        padding: 8px 6px;
    }
    table {
        width: 100%;
    }
    .btn-success {
        width: 100%;
        justify-content: center;
    }
}
</style>

@extends('layouts.app')

@section('content')
    <h1>Liste des matchs</h1>

    <a href="{{ route('matchs.create') }}" class="btn btn-success mb-3">
    <i class="bi bi-plus-circle"> Ajouter un match</i> 
    </a>

    <table border="1" cellpadding="10">
        <tr>
            <th>Équipe 1</th>
            <th>Équipe 2</th>
            <th>Score</th>
            <th>Date</th>
        </tr>
        @foreach($matchs as $match)
            <tr>
                <td>{{ $match->equipe1->nom ?? 'Inconnue' }}</td>
                <td>{{ $match->equipe2->nom ?? 'Inconnue' }}</td>
                <td>{{ $match->score_equipe1 }} - {{ $match->score_equipe2 }}</td>
                <td>{{ $match->date_match }}</td>
            </tr>
        @endforeach
    </table>
@endsection
