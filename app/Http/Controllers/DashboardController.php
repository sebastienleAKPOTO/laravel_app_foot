<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord de l'utilisateur connecté.
     */
    public function index()
    {
        // Optionnel : on peut envoyer l'utilisateur à la vue si besoin
        $user = Auth::user();

        // Afficher la vue dashboard
        return view('dashboard', compact('user'));
    }
}
