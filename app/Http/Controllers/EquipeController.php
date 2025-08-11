<?php

namespace App\Http\Controllers;

use App\Models\Equipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EquipeController extends Controller
{
    // Affiche la liste des équipes
    public function index()
    {
        $equipes = Equipe::all();
        return view('equipes.index', compact('equipes'));
    }

    // Affiche le formulaire de création d’une équipe
    public function create()
    {
        // $equipes = Equipe::all();
        return view('equipes.create');
    }

    // Enregistre une nouvelle équipe en base de données
    public function store(Request $request)
    {
        // Validation des données envoyées
        $request->validate([
            'nom' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $logoPath = null;

        // Si un logo est envoyé, on le stocke
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        // Création de l'équipe avec les données validées
        Equipe::create([
            'nom' => $request->nom,
            'pays' => $request->pays,
            'logo' => $logoPath,
        ]);

        return redirect()->route('equipes.index')->with('success', 'Équipe créée avec succès.');
    }

    // Affiche les détails d’une équipe
    public function show($id)
    {
        $equipe = Equipe::findOrFail($id);
        return view('equipes.show', compact('equipe'));
    }

    // Affiche le formulaire d’édition d’une équipe
    public function edit($id)
    {
        $equipe = Equipe::findOrFail($id);
        return view('equipes.edit', compact('equipe'));
    }

    // Met à jour une équipe existante
    public function update(Request $request, $id)
    {
        $equipe = Equipe::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Si un nouveau logo est envoyé
        if ($request->hasFile('logo')) {
            // Supprimer l'ancien logo s'il existe
            if ($equipe->logo) {
                Storage::disk('public')->delete($equipe->logo);
            }

            // Stocker le nouveau
            $logoPath = $request->file('logo')->store('logos', 'public');
            $equipe->logo = $logoPath;
        }

        // Mise à jour des autres champs
        $equipe->nom = $request->nom;
        $equipe->pays = $request->pays;
        $equipe->save();

        return redirect()->route('equipes.index')->with('success', 'Équipe mise à jour.');
    }

    // Supprime une équipe
    public function destroy($id)
    {
        $equipe = Equipe::findOrFail($id);

        // Supprimer le logo de stockage s'il existe
        if ($equipe->logo) {
            Storage::disk('public')->delete($equipe->logo);
        }

        $equipe->delete();

        return redirect()->route('equipes.index')->with('success', 'Équipe supprimée.');
    }
}
