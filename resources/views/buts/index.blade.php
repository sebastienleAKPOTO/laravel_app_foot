<style>
    body {
    font-family: Arial, sans-serif;
    background: #f6f8fa;
    margin: 0;
    padding: 0;
}

.nouveau-but {
    display: inline-block;
    margin: 20px auto 10px auto;
    background: #43a047;
    color: #fff !important;
    padding: 10px 20px;
    border-radius: 5px;
    font-weight: bold;
    font-size: 16px;
    box-shadow: 0 2px 6px rgba(67,160,71,0.08);
    transition: background 0.2s;
    text-align: center;
    text-decoration: none;
}
.nouveau-but:hover {
    background: #2e7031;
    text-decoration: none;
}

h1 {
    color: #333;
    margin-top: 30px;
    text-align: center;
}

a {
    color: #1976d2;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

table {
    margin: 30px auto;
    border-collapse: collapse;
    width: 90%;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

th, td {
    padding: 12px 16px;
    text-align: center;
}

th {
    background: #1976d2;
    color: #fff;
    font-weight: 600;
}

tr:nth-child(even) {
    background: #f0f4f8;
}

button {
    background: #e53935;
    color: #fff;
    border: none;
    padding: 6px 12px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
}

button:hover {
    background: #b71c1c;
}
</style>

<!-- resources/views/buts/index.blade.php -->
@extends('layouts.app')

@section('content')
    <h1>Liste des Buts</h1>

    <a href="{{ route('buts.create') }}" class="nouveau-but">+ Nouveau But</a>
    {{-- <a href="{{ route('buts.create') }}">+ Nouveau But</a> --}}

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Joueur</th>
                <th>Match</th>
                <th>Minute</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buts as $but)
                <tr>
                    <td>{{ $but->id }}</td>
                    <td>{{ $but->joueur->nom ?? 'N/A' }}</td>
                    <td>{{ $but->matchFoot->id ?? 'N/A' }}</td>
                    <td>{{ $but->minute }}'</td>
                    <td>
                        <a href="{{ route('buts.edit', $but) }}">Modifier</a> |
                        <form action="{{ route('buts.destroy', $but) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
