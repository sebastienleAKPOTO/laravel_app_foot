<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEquipeRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette requête.
     */
    public function authorize(): bool
    {
        return true; // true = tout le monde peut faire la requête
    }

    /**
     * Règles de validation pour la création d'une équipe.
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255|unique:equipes,nom',
            'pays' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // 2 Mo max
        ];
    }

    /**
     * Messages personnalisés pour les erreurs de validation.
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de l’équipe est obligatoire.',
            'nom.unique' => 'Cette équipe existe déjà.',
            'pays.required' => 'Le pays est obligatoire.',
            'logo.image' => 'Le logo doit être une image.',
            'logo.mimes' => 'Le logo doit être au format JPG, JPEG ou PNG.',
            'logo.max' => 'Le logo ne doit pas dépasser 2 Mo.',
        ];
    }
}
