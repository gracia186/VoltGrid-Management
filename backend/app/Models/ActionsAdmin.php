<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionsAdmin extends Model
{
     protected $table = 'actions_admin';

    protected $primaryKey = 'id_action';

    protected $fillable = [
        'id_utilisateur',
        'action'
    ];


    public function utilisateur()
    {
        return $this->belongsTo(Utilisateurs::class, 'id_utilisateur');
    }
}
