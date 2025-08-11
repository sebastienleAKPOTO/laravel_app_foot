<style>
.container {
    max-width: 480px;
    margin: 40px auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    padding: 32px 28px 24px 28px;
    border: #125ea7 solid;
}

h1 {
    text-align: center;
    color: #1976d2;
    margin-bottom: 28px;
}

.alert-danger {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #e57373;
    border-radius: 5px;
    padding: 12px 18px;
    margin-bottom: 18px;
}

.mb-3 {
    margin-bottom: 18px;
}

.form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 6px;
    display: block;
}

.form-control {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid #cfd8dc;
    border-radius: 4px;
    font-size: 15px;
    background: #f6f8fa;
    margin-top: 3px;
    margin-bottom: 2px;
    transition: border 0.2s;
}

.form-control:focus {
    border-color: #1976d2;
    outline: none;
    background: #fff;
}

.btn-primary {
    background: #1976d2;
    color: #fff;
    border: none;
    padding: 11px 0;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    width: 100%;
    transition: background 0.2s;
}

.btn-primary:hover {
    background: #125ea7;
}
</style>

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer un nouveau match</h1>

    {{-- Affichage des erreurs de validation --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire de création de match --}}
    <form action="{{ route('matchs.store') }}" method="POST">
        @csrf

        {{-- Équipe 1 --}}
        <div class="mb-3">
            <label for="equipe1_id" class="form-label">Équipe à Domicile</label>
            <select name="equipe1_id" id="equipe1_id" class="form-control" required>
                <option value="">Equipe à Domicile</option>
                @foreach($equipes as $equipe)
                    <option value="{{ $equipe->id }}">{{ $equipe->nom }}</option>
                @endforeach
            </select>
        </div>

        {{-- Équipe 2 --}}
        <div class="mb-3">
            <label for="equipe2_id" class="form-label">Equipe à l'exterieur</label>
            <select name="equipe2_id" id="equipe2_id" class="form-control" required>
                <option value="">Equipe à l'exterieur</option>
                @foreach($equipes as $equipe)
                    <option value="{{ $equipe->id }}">{{ $equipe->nom }}</option>
                @endforeach
            </select>
        </div>

        {{-- Date du match --}}
        <div class="mb-3">
            <label for="date" class="form-label">Date du match</label>
            <input type="date" name="date" id="date" class="form-control" required>
        </div>

        {{-- Heure du match --}}
        <div class="mb-3">
            <label for="heure" class="form-label">Heure du match</label>
            <input type="time" name="heure" id="heure" class="form-control" required>
        </div>

        {{-- Statut du match --}}
        <div class="mb-3">
            <label for="statut" class="form-label">Statut</label>
            <select name="statut" id="statut" class="form-control">
                <option value="à venir">À venir</option>
                <option value="en cours">En cours</option>
                <option value="terminé">Terminé</option>
            </select>
        </div>

        {{-- Bouton soumettre --}}
        <button type="submit" class="btn btn-primary">Créer le match</button>
    </form>
</div>
@endsection
