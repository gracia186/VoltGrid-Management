<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisateurs extends Model
{
    public function incidents()
{
    return $this->hasMany(Incidents::class, 'id_utilisateur');
}
protected $fillable = [
    'nom',
    'prenom',
    'email',
    'mot_de_passe',
    'role'
];
}
