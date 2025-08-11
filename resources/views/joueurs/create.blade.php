<style>

form {
    max-width: 400px;
    margin: 30px auto;
    padding: 24px 32px;
    background: #fff;
    border: #125ea7 solid;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    display: flex;
    flex-direction: column;
    gap: 12px;
}

form label {
    font-weight: 600;
    margin-bottom: 4px;
    color: #333;
}

form input[type="text"],
form input[type="number"],
form input[type="file"],
form select {
    padding: 8px 10px;
    border: 1px solid #cfd8dc;
    border-radius: 4px;
    font-size: 15px;
    background: #f6f8fa;
    margin-bottom: 8px;
}

form button[type="submit"] {
    background: #1976d2;
    color: #fff;
    border: none;
    padding: 10px 0;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
    transition: background 0.2s;
}

form button[type="submit"]:hover {
    background: #125ea7;
}

h1 {
    text-align: center;
    color: #333;
    margin-top: 30px;
    margin-bottom: 20px;
}

</style>

@extends('layouts.app')

@section('content')
    <h1>Ajouter un Joueur</h1>

    <form action="{{ route('joueurs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nom :</label>
        <input type="text" name="nom" required>

        <br>

        <label>Poste :</label>
        <input type="text" name="poste" required>

        <br>

        <label>Taille (m) :</label>
        <input type="number" name="taille" required>

        <br>

        <label>Poids (kg) :</label>
        <input type="number" name="poids" required>

        <br>

        <label>Équipe :</label>
        <select name="equipe_id" required>
            @foreach($equipes as $equipe)
                <option value="{{ $equipe->id }}">{{ $equipe->nom }}</option>
            @endforeach
        </select>

        <br>

        <label>Photo :</label>
        <input type="file" name="photo">

        <br>

        <label>Âge :</label>
        <input type="number" name="age" required>
        <br>

        <label>Vitesse :</label>
        <input type="number" step="0.1" name="vitesse" required>
        <br>

        <label>Pays :</label>
        <input type="text" name="pays" required>
        <br>

        <button type="submit">Enregistrer</button>
    </form>
@endsection
