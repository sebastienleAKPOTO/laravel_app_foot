<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipe extends Model
{
    protected $fillable = [
        'nom',
        'pays',
        'logo',
    ];


        public function joueurs()
    {
        return $this->hasMany(Joueur::class);
    }
}


