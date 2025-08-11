<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Joueur extends Model
{
     use HasFactory;

    protected $fillable = [
        'nom',
         'poste', 
         'taille', 
         'poids', 
         'equipe_id', 
         'photo'
    ];

        public function equipe()
    {
    return $this->belongsTo(Equipe::class);
    }

    public function buts()
    {
    return $this->hasMany(But::class);
    }
}
