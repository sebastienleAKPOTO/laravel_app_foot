<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class But extends Model
{
    // Champs autorisés au remplissage en masse
    protected $fillable = [
        'joueur_id',
        'match_foot_id',
        'minute',
        'seconde',
    ];

    // Relation : ce but appartient à un joueur
    public function joueur()
    {
        return $this->belongsTo(Joueur::class);
    }

    // Relation : ce but appartient à un match
    public function matchFoot()
    {
        return $this->belongsTo(MatchFoot::class);
    }
}
