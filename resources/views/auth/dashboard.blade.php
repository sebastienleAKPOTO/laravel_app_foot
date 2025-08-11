@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <div class="container">
        <h2 class="mb-4">Bienvenue, {{ Auth::user()->name }} !</h2>

        <div class="row">
            <!-- Accès aux équipes -->
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Équipes</h5>
                        <p class="card-text">Voir, ajouter ou modifier les équipes.</p>
                        <a href="{{ route('equipes.index') }}" class="btn btn-primary">Gérer les équipes</a>
                    </div>
                </div>
            </div>

            <!-- Accès aux joueurs -->
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Joueurs</h5>
                        <p class="card-text">Consulter la liste des joueurs et leurs statistiques.</p>
                        <a href="{{ route('joueurs.index') }}" class="btn btn-success">Gérer les joueurs</a>
                    </div>
                </div>
            </div>

            <!-- Accès aux matchs -->
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Matchs</h5>
                        <p class="card-text">Voir les matchs passés ou à venir.</p>
                        <a href="{{ route('matchs.index') }}" class="btn btn-info">Gérer les matchs</a>
                    </div>
                </div>
            </div>

            <!-- Accès aux buts -->
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Buts</h5>
                        <p class="card-text">Ajouter et consulter les buts marqués.</p>
                        <a href="{{ route('buts.index') }}" class="btn btn-warning">Gérer les buts</a>
                    </div>
                </div>
            </div>

            <!-- Gérer le compte -->
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Mon compte</h5>
                        <p class="card-text">Modifier vos informations personnelles.</p>
                        <a href="{{ route('profile.edit') }}" class="btn btn-secondary">Gérer mon profil</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Déconnexion -->
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-danger">Déconnexion</button>
        </form>
    </div>
@endsection
