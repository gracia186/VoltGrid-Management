<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incidents extends Model
{
    public function utilisateur()
        {
            return $this->belongsTo(Utilisateurs::class, 'id_utilisateur');
        }
    public function categories()
        {
            return $this->belongsToMany(
                Categories::class,
                'appartenir',
                'id_incident',
                'id_categorie'
            );
        }
  protected $fillable = [
    'titre',
    'categorie',
    'localisation',
    'priorite_incident',
    'description',
    'image',
    'statut',
    'id_utilisateur',
    'id_categorie'
];

}
