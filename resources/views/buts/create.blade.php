<style>
body {
    background: #349ac9;
    font-family: 'Segoe UI', Arial, sans-serif;
}

h1 {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 30px;
}

form {
    background: #fff;
    border: #2980b9 solid;
    max-width: 400px;
    margin: 40px auto;
    padding: 30px 25px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(44, 62, 80, 0.08);
}

form div {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 7px;
    color: #34495e;
    font-weight: 500;
}

input[type="text"],
input[type="file"] {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #bdc3c7;
    border-radius: 5px;
    font-size: 1em;
    background: #f9f9f9;
}

input[type="file"] {
    padding: 4px 0;
}

button[type="submit"] {
    background: #2980b9;
    color: #fff;
    border: none;
    padding: 12px 0;
    width: 100%;
    border-radius: 5px;
    font-size: 1.1em;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.2s;
}

button[type="submit"]:hover {
    background: #1c5d85;
}

ul {
    color: #646474;
    background: #585080;
    border: 1px solid #b2b1b6;
    border-radius: 5px;
    padding: 10px 18px;
    margin-bottom: 20px;
    list-style: disc inside;
}
</style>

<!-- resources/views/buts/create.blade.php -->

@extends('layouts.app')

@section('content')
    <h1>Ajouter un But</h1>

    <form action="{{ route('buts.store') }}" method="POST">
        @csrf

        <label for="joueur_id">Joueur :</label>
        <select name="joueur_id" required>
            @foreach($joueurs as $joueur)
                <option value="{{ $joueur->id }}">{{ $joueur->nom }}</option>
            @endforeach
        </select>

        <br><br>

        <label for="match_id">Match :</label>
        <select name="match_id" required>
            @foreach($matchs as $match)
                <option value="{{ $match->id }}">Match #{{ $match->id }}</option>
            @endforeach
        </select>

        <br><br>

        <label for="minute">Minute :</label>
        <input type="number" name="minute" min="1" max="120" required>

        <br><br>

        <label for="seconde">Seconde :</label>
        <input type="number" name="seconde" min="1" max="120" required>

        <br><br>

        <button type="submit">Enregistrer</button>
    </form>
@endsection
