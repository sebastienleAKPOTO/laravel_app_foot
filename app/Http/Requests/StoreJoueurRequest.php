<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJoueurRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Autoriser tous les utilisateurs ou ajuster si nécessaire
    }

    public function rules()
    {
        return [
            'nom'       => 'required|string|max:255',
            'equipe_id' => 'nullable|exists:equipes,id', // Peut être sans équipe au départ
            'poste'     => 'required|string|max:100',
            'taille'    => 'required|numeric|min:100|max:250', // en cm
            'poids'     => 'required|numeric|min:30|max:150',  // en kg
            'age'       => 'required|integer|min:15|max:50',
            'vitesse'   => 'nullable|numeric|min:0|max:50',    // m/s ou km/h selon ta logique
            'pays'      => 'required|string|max:100',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Photo du joueur
        ];
    }

    public function messages()
    {
        return [
            'nom.required'       => 'Le nom du joueur est obligatoire.',
            'equipe_id.exists'   => 'L’équipe sélectionnée n’existe pas.',
            'poste.required'     => 'Le poste du joueur est obligatoire.',
            'taille.required'    => 'La taille est obligatoire.',
            'taille.numeric'     => 'La taille doit être un nombre.',
            'poids.required'     => 'Le poids est obligatoire.',
            'poids.numeric'      => 'Le poids doit être un nombre.',
            'age.required'       => 'L’âge est obligatoire.',
            'age.integer'        => 'L’âge doit être un nombre entier.',
            'pays.required'      => 'Le pays est obligatoire.',
            'photo.image'        => 'Le fichier doit être une image.',
            'photo.mimes'        => 'L’image doit être au format JPG ou PNG.',
            'photo.max'          => 'La taille de l’image ne doit pas dépasser 2 Mo.',
        ];
    }
}
