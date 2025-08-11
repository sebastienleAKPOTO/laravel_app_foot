<!-- resources/views/buts/edit.blade.php -->

@extends('layouts.app')

@section('content')
    <h1>Modifier un But</h1>

    <form action="{{ route('buts.update', $but) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="joueur_id">Joueur :</label>
        <select name="joueur_id" required>
            @foreach($joueurs as $joueur)
                <option value="{{ $joueur->id }}" {{ $but->joueur_id == $joueur->id ? 'selected' : '' }}>
                    {{ $joueur->nom }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label for="match_foot_id">Match :</label>
        <select name="match_foot_id" required>
            @foreach($matchs as $match)
                <option value="{{ $match->id }}" {{ $but->match_foot_id == $match->id ? 'selected' : '' }}>
                    Match #{{ $match->id }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label for="minute">Minute :</label>
        <input type="number" name="minute" value="{{ $but->minute }}" min="1" max="120" required>

        <br><br>

        <button type="submit">Mettre à jour</button>
    </form>
@endsection
