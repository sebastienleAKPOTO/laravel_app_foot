<?php

namespace App\Http\Controllers;

use App\Models\MatchFoot;
use App\Models\Equipe;
use Illuminate\Http\Request;

class MatchFootController extends Controller
{
    // Affiche la liste des matchs
    public function index()
    {
        $matchs = MatchFoot::with(['equipe1', 'equipe2'])->get();
        return view('matchs.index', compact('matchs'));
    }

    // Affiche le formulaire de création d’un match
    public function create()
    {
        $equipes = Equipe::all(); // On récupère toutes les équipes
        return view('matchs.create', compact('equipes'));
    }

    // Enregistre un nouveau match
    public function store(Request $request)
    {
        $request->validate([
            'equipe1_id' => 'required|exists:equipes,id|different:equipe2_id',
            'equipe2_id' => 'required|exists:equipes,id',
            'date' => 'required|date',
            'heure' => 'required',
            'statut' => 'required|in:à venir,en cours,terminé',
        ]);

        MatchFoot::create($request->all());

        return redirect()->route('matchs.index')->with('success', 'Match créé avec succès.');
    }

    // Affiche un match spécifique
    public function show(MatchFoot $match)
    {
        return view('matchs.show', compact('match'));
    }

    // Affiche le formulaire d’édition
    public function edit(MatchFoot $match)
    {
        $equipes = Equipe::all();
        return view('matchs.edit', compact('match', 'equipes'));
    }

    // Met à jour un match
    public function update(Request $request, MatchFoot $match)
    {
        $request->validate([
            'equipe1_id' => 'required|exists:equipes,id|different:equipe2_id',
            'equipe2_id' => 'required|exists:equipes,id',
            'date' => 'required|date',
            'heure' => 'required',
            'score1' => 'nullable|integer|min:0',
            'score2' => 'nullable|integer|min:0',
            'statut' => 'required|in:à venir,en cours,terminé',
        ]);

        $match->update($request->all());

        return redirect()->route('matchs.index')->with('success', 'Match mis à jour avec succès.');
    }

    // Supprime un match
    public function destroy(MatchFoot $match)
    {
        $match->delete();
        return redirect()->route('matchs.index')->with('success', 'Match supprimé avec succès.');
    }
}
