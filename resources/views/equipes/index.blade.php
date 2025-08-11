<!-- resources/views/equipes/index.blade.php -->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des équipes</title>
    <!-- Inclusion de Bootstrap depuis CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-4">
    <h1 class="mb-4">Liste des équipes</h1>

    <!-- Message de succès -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Lien vers le formulaire de création -->
    <a href="{{ route('equipes.create') }}" class="btn btn-primary mb-3">Ajouter une équipe</a>

    <!-- Tableau des équipes -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Pays</th>
                <th>Logo</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($equipes as $equipe)
            <tr>
                <td>{{ $equipe->nom }}</td>
                <td>{{ $equipe->pays }}</td>
                <td>
                    @if($equipe->logo)
                        <img src="{{ asset('storage/' . $equipe->logo) }}" alt="Logo" width="60">
                    @else
                        Aucun logo
                    @endif
                </td>
                <td>
                    <!-- Bouton voir -->
                    <a href="{{ route('equipes.show', $equipe) }}" class="btn btn-info btn-sm">Voir</a>

                    <!-- Bouton modifier -->
                    <a href="{{ route('equipes.edit', $equipe) }}" class="btn btn-warning btn-sm">Modifier</a>

                    <!-- Formulaire de suppression -->
                    <form action="{{ route('equipes.destroy', $equipe) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">Aucune équipe trouvée.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
