<style>
body {
    background: #f7f7f7;
    font-family: 'Segoe UI', Arial, sans-serif;
}

h1 {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 30px;
}

form {
    background: #fff;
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
    color: #f2f1f7;
    background: #475886;
    border: 1px solid #e9dfde;
    border-radius: 5px;
    padding: 10px 18px;
    margin-bottom: 20px;
    list-style: disc inside;
}

</style>


@extends('layouts.app')

@section('title', 'Modifier une équipe')

@section('content')
    <h1>Modifier l’équipe : {{ $equipe->nom }}</h1>

    {{-- Affichage des erreurs de validation --}}
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('equipes.update', $equipe->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="nom">Nom de l'équipe :</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom', $equipe->nom) }}" required>
        </div>

        <div>
            <label for="pays">Pays :</label>
            <input type="text" name="pays" id="pays" value="{{ old('pays', $equipe->pays) }}" required>
        </div>

        <div>
            <label for="logo">Logo :</label>
            @if ($equipe->logo)
                <div>
                    <img src="{{ asset('storage/' . $equipe->logo) }}" alt="Logo de {{ $equipe->nom }}" width="100">
                </div>
            @endif
            <input type="file" name="logo" id="logo">
        </div>

        <button type="submit">Mettre à jour</button>
    </form>
@endsection
