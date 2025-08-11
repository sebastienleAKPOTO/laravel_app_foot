<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreButRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Autoriser tous les utilisateurs ou ajuster si nécessaire
    }

    public function rules()
    {
        return [
            'match_id'    => 'required|exists:match_foots,id', // Le but doit être lié à un match existant
            'joueur_id'   => 'required|exists:joueurs,id',     // Le but doit être lié à un joueur existant
            'minute'      => 'required|integer|min:0|max:120', // Minute du but
            'seconde'     => 'required|integer|min:0|max:59',  // Seconde du but
        ];
    }

    public function messages()
    {
        return [
            'match_id.required'  => 'Le match est obligatoire.',
            'match_id.exists'    => 'Le match sélectionné n’existe pas.',
            'joueur_id.required' => 'Le joueur est obligatoire.',
            'joueur_id.exists'   => 'Le joueur sélectionné n’existe pas.',
            'minute.required'    => 'La minute du but est obligatoire.',
            'minute.integer'     => 'La minute doit être un nombre.',
            'minute.min'         => 'La minute ne peut pas être négative.',
            'minute.max'         => 'La minute ne peut pas dépasser 120.',
            'seconde.required'   => 'La seconde du but est obligatoire.',
            'seconde.integer'    => 'La seconde doit être un nombre.',
            'seconde.min'        => 'La seconde ne peut pas être négative.',
            'seconde.max'        => 'La seconde ne peut pas dépasser 59.',
        ];
    }
}
