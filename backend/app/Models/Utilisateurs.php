<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Utilisateurs extends Authenticatable
{
    protected $primaryKey = 'id_utilisateur';
    public function incidents()
{
    return $this->hasMany(Incidents::class, 'id_utilisateur');
}
public $timestamps = true;
protected $table = 'utilisateurs';
protected $fillable = [
    'nom',
    'prenom',
    'email',
    'mot_de_passe',
    'role'
];

}
