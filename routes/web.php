<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JoueurController;
use App\Http\Controllers\MatchFootController;
use App\Http\Controllers\ButController;
use App\Http\Controllers\ProfileController;


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('auth.dashboard');
})->middleware('auth')->name('dashboard');

// Route::resource('equipes', EquipeController::class);


// Affiche toutes les équipes
Route::get('/equipes', [EquipeController::class, 'index'])->name('equipes.index');

// Affiche le formulaire de création
Route::get('/equipes/create', [EquipeController::class, 'create'])->name('equipes.create');

// Enregistre une nouvelle équipe
Route::post('/equipes', [EquipeController::class, 'store'])->name('equipes.store');

// Affiche une équipe en particulier
Route::get('/equipes/{equipe}', [EquipeController::class, 'show'])->name('equipes.show');

// Affiche le formulaire d’édition
Route::get('/equipes/{equipe}/edit', [EquipeController::class, 'edit'])->name('equipes.edit');

// Met à jour une équipe
Route::put('/equipes/{equipe}', [EquipeController::class, 'update'])->name('equipes.update');

// Supprime une équipe
Route::delete('/equipes/{equipe}', [EquipeController::class, 'destroy'])->name('equipes.destroy');


// Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

// Route::get('/guest/joueurs/{joueur}', [JoueurController::class, 'show'])->name('joueurs.show');
Route::get('password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');


// pour profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // pour joueur
    Route::resource('joueurs', JoueurController::class);
   
    // Route::resource('joueurs', JoueurController::class)->except(['index', 'show']);

    // pour les matchs
    Route::resource('matchs', MatchFootController::class);

    // pour les buts
    Route::resource('buts', ButController::class);

    // pour créer les équipes
    Route::post('/equipes', [EquipeController::class, 'store'])->name('equipes.store');
});



