<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchFoot extends Model
{
    // Champs autorisés pour le remplissage automatique
    protected $fillable = [
        'equipe1_id',
        'equipe2_id',
        'date',
        'heure',
        'score1',
        'score2',
        'statut',
    ];

    protected $table = 'match_feet';


    // Relation avec la première équipe
    public function equipe1()
    {
        return $this->belongsTo(Equipe::class, 'equipe1_id');
    }

    // Relation avec la deuxième équipe
    public function equipe2()
    {
        return $this->belongsTo(Equipe::class, 'equipe2_id');
    }

    // Relation avec les buts associés à ce match
    public function buts()
    {
        return $this->hasMany(But::class);
    }
}
