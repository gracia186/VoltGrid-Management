<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incidents extends Model
{
protected $primaryKey = 'id_incident';
public function utilisateur()
        {
            return $this->belongsTo(Utilisateurs::class, 'id_utilisateur');
        }
public function categorie()
{
    return $this->belongsTo(Categories::class, 'id_categorie','id_categorie');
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
    'id_categorie',
    'latitude',
    'longitude',
    'nom_declarant',
    'prenom_declarant',
    'telephone_declarant',
    'id_agent',
    'reference_invite',
];
public function agent()
{
    return $this->belongsTo(Utilisateurs::class, 'id_agent', 'id_utilisateur');
}

}
