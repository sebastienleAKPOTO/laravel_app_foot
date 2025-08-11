<style>
body {
    background: #f7f7f7;
    font-family: 'Segoe UI', Arial, sans-serif;
}

/* Ajoutez ce bloc dans votre <style> */
.ajouter-joueur-btn {
    display: block;
    margin: 0 auto 25px auto;
    background: #27ae60;
    color: #fff;
    padding: 12px 28px;
    border-radius: 6px;
    border: none;
    font-size: 1.1em;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(39, 174, 96, 0.10);
    transition: background 0.2s, box-shadow 0.2s;
}

.ajouter-joueur-btn:hover {
    background: #219150;
    box-shadow: 0 4px 12px rgba(39, 174, 96, 0.18);
}

h1 {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 30px;
}

a[href*="joueurs.create"] {
    display: inline-block;
    background: #27ae60;
    color: #fff;
    padding: 10px 18px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    margin-bottom: 22px;
    transition: background 0.2s;
}

a[href*="joueurs.create"]:hover {
    background: #219150;
}

table {
    width: 90%;
    margin: 0 auto 30px auto;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 2px 8px rgba(44, 62, 80, 0.08);
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 14px 12px;
    text-align: left;
}

th {
    background: #2980b9;
    color: #fff;
    font-weight: 600;
}

tr:nth-child(even) {
    background: #f2f6fa;
}

tr:hover {
    background: #eaf3fa;
}

td a {
    color: #2980b9;
    text-decoration: none;
    margin-right: 8px;
    font-weight: 500;
}

td a:hover {
    text-decoration: underline;
}

button[type="submit"] {
    background: #c0392b;
    color: #fff;
    border: none;
    padding: 7px 14px;
    border-radius: 4px;
    font-size: 0.95em;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.2s;
}

button[type="submit"]:hover {
    background: #922b1a;
}
</style>

@extends('layouts.app')

@section('content')
    <h1>Liste des Joueurs</h1>

    {{-- <a href="{{ route('joueurs.create') }}" style="text-align: center"><button>+ Ajouter un joueur</button></a> --}}
    <a href="{{ route('joueurs.create') }}">
    <button class="ajouter-joueur-btn">+ Ajouter un joueur</button>
    </a>


    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Équipe</th>
                <th>Position</th>
                <th>Taille (cm)</th>
                <th>Poids (kg)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($joueurs as $joueur)
                <tr>
                    <td>{{ $joueur->nom }}</td>
                    <td>{{ $joueur->equipe->nom ?? 'Aucune' }}</td>
                    <td>{{ $joueur->poste }}</td>
                    <td>{{ $joueur->taille }}</td>
                    <td>{{ $joueur->poids }}</td>
                    <td>
                        <a href="{{ route('joueurs.edit', $joueur) }}">Modifier</a> |
                        <form action="{{ route('joueurs.destroy', $joueur) }}" method="POST" style="display:inline;">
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
