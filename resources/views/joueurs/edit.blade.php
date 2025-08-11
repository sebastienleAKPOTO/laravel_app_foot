@extends('layouts.app')

@section('content')
    <h1>Modifier le Joueur</h1>

    <form action="{{ route('joueurs.update', $joueur) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nom :</label>
        <input type="text" name="nom" value="{{ $joueur->nom }}" required>

        <br><br>

        <label>Poste :</label>
        <input type="text" name="poste" value="{{ $joueur->poste }}" required>

        <br><br>

        <label>Taille (cm) :</label>
        <input type="number" name="taille" value="{{ $joueur->taille }}" required>

        <br><br>

        <label>Poids (kg) :</label>
        <input type="number" name="poids" value="{{ $joueur->poids }}" required>

        <br><br>

        <label>Équipe :</label>
        <select name="equipe_id" required>
            @foreach($equipes as $equipe)
                <option value="{{ $equipe->id }}" {{ $joueur->equipe_id == $equipe->id ? 'selected' : '' }}>
                    {{ $equipe->nom }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Photo :</label>
        <input type="file" name="photo">
        @if($joueur->photo)
            <br>
            <img src="{{ asset('storage/' . $joueur->photo) }}" alt="photo" width="100">
        @endif

        <br><br>

        <button type="submit">Mettre à jour</button>
    </form>
@endsection
