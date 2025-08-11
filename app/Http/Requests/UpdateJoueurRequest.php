<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJoueurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            //'age' => 'required|integer|min:15|max:50',
            'poste' => 'required|string|max:100',
            'equipe_id' => 'required|exists:equipes,id',

            // Ici pareil que pour Store, mais photo reste optionnelle
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du joueur est obligatoire.',
            'prenom.required' => 'Le prénom du joueur est obligatoire.',
            //'age.required' => 'L\'âge est obligatoire.',
            'poste.required' => 'Le poste du joueur est obligatoire.',
            'equipe_id.required' => 'L\'équipe doit être sélectionnée.',
            'equipe_id.exists' => 'L\'équipe sélectionnée n\'existe pas.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'La photo doit être au format JPG, JPEG ou PNG.',
        ];
    }
}
