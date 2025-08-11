<?php

namespace App\Http\Controllers;

use App\Models\But;
use App\Models\Joueur;
use App\Models\MatchFoot;
use Illuminate\Http\Request;
use App\Http\Requests\StoreButRequest;

class ButController extends Controller
{
    // Affiche tous les buts
    public function index()
    {
        $buts = But::with(['joueur', 'matchFoot'])->get();
        return view('buts.index', compact('buts'));
    }

    // Formulaire de création d’un but
    public function create()
    {
        $joueurs = Joueur::all();
        $matchs = MatchFoot::all();
        return view('buts.create', compact('joueurs', 'matchs'));
    }

    // Enregistre un nouveau but
    public function store(StoreButRequest $request)
    {
        But::create($request->validated());

        return redirect()->route('buts.index')
            ->with('success', 'But enregistré avec succès.');
    }

    // Affiche un but en particulier
    public function show(But $but)
    {
        return view('buts.show', compact('but'));
    }

    // Formulaire d’édition d’un but
    public function edit(But $but)
    {
        $joueurs = Joueur::all();
        $matchs = MatchFoot::all();
        return view('buts.edit', compact('but', 'joueurs', 'matchs'));
    }

    // Met à jour un but
    public function update(StoreButRequest $request, But $but)
    {
        $but->update($request->validated());

        return redirect()->route('buts.index')
            ->with('success', 'But mis à jour avec succès.');
    }

    // Supprime un but
    public function destroy(But $but)
    {
        $but->delete();

        return redirect()->route('buts.index')
            ->with('success', 'But supprimé avec succès.');
    }
}
