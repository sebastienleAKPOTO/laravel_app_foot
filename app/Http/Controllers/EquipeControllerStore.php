<?php

namespace App\Http\Controllers;

use App\Models\Equipe;
use Illuminate\Http\Request;
use App\Http\Requests\StoreEquipeRequest;

class EquipeController extends Controller
{
    /**
     * Enregistrer une nouvelle équipe dans la base
     */
    public function store(Request $request)
    {
        // 1. Validation des données
        $validated = $request->validate([
            'nom'  => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 2. Gestion de l'upload du logo
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        // 3. Création de l'équipe
        Equipe::create($validated);

        // 4. Redirection avec message de succès
        return redirect()->route('equipes.index')->with('success', 'Équipe créée avec succès.');
    }
}

//     public function store(StoreEquipeRequest $request)
// {
//     // Gestion de l'upload du logo
//     $logoPath = null;
//     if ($request->hasFile('logo')) {
//         $logoPath = $request->file('logo')->store('logos', 'public');
//     }

//     // Création de l’équipe
//     \App\Models\Equipe::create([
//         'nom' => $request->nom,
//         'pays' => $request->pays,
//         'logo' => $logoPath,
//     ]);

//     return redirect()->route('equipes.index')->with('success', 'Équipe créée avec succès !');
// }
