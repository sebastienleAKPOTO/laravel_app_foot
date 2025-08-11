@extends('layouts.app')

@section('title', 'Détails de l’équipe')

@section('content')
    <h1>{{ $equipe->nom }}</h1>

    <p><strong>Pays :</strong> {{ $equipe->pays }}</p>

    @if ($equipe->logo)
        <div>
            <img src="{{ asset('storage/' . $equipe->logo) }}" alt="Logo de {{ $equipe->nom }}" width="150">
        </div>
    @endif

    <a href="{{ route('equipes.edit', $equipe->id) }}">Modifier</a>
    <form action="{{ route('equipes.destroy', $equipe->id) }}" method="POST" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Supprimer cette équipe ?')">Supprimer</button>
    </form>
@endsection
