<?php

namespace App\Http\Controllers;

use App\Models\Equipe;
use App\Models\Joueur;
use Illuminate\Http\Request;

class JoueurController extends Controller
{
    // 1. Affiche la liste des joueurs
    public function index()
    {
        $joueurs = Joueur::with('equipe')->get(); // Récupère les joueurs avec leur équipe
        return view('joueurs.index', compact('joueurs'));
    }

    // 2. Formulaire de création
    public function create()
    {
        $equipes= Equipe::all();
        return view('joueurs.create',compact('equipes'));
    }

    // 3. Enregistrement d’un nouveau joueur
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'age' => 'required|integer|min:10|max:60',
            'taille' => 'required|numeric|min:1|max:2.5',
            'poids' => 'required|numeric|min:30|max:150',
            'vitesse' => 'required|numeric|min:1|max:15',
            'pays' => 'required|string|max:100',
            'equipe_id' => 'required|exists:equipes,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('joueurs', 'public');
        }

        //Joueur::create($request->validated());

        Joueur::create($validated);

        return redirect()->route('joueurs.index')->with('success', 'Joueur ajouté avec succès.');
    }

    // 4. Affiche un joueur spécifique
    public function show(Joueur $joueur)
    {
        $equipes = Equipe::all();
        return view('joueurs.show', compact('joueur'));
    }

    // 5. Formulaire d’édition
    public function edit(Joueur $joueur)
    {
        return view('joueurs.edit', compact('joueur'));
    }

    // 6. Mise à jour du joueur
    public function update(Request $request, Joueur $joueur)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'age' => 'required|integer|min:10|max:60',
            'taille' => 'required|numeric|min:1|max:2.5',
            'poids' => 'required|numeric|min:30|max:150',
            'vitesse' => 'required|numeric|min:1|max:15',
            'pays' => 'required|string|max:100',
            'equipe_id' => 'required|exists:equipes,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('joueurs', 'public');
        }

        $joueur->update($validated);

        return redirect()->route('joueurs.index')->with('success', 'Joueur mis à jour.');
    }

    // 7. Suppression du joueur
    public function destroy(Joueur $joueur)
    {
        $joueur->delete();
        return redirect()->route('joueurs.index')->with('success', 'Joueur supprimé.');
    }
}
