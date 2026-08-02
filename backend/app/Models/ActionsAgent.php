<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionsAgent extends Model
{
     protected $table = 'actions_agents';

    protected $fillable = [
        'id_agent',
        'action',
    ];

    public function agent()
    {
        return $this->belongsTo(Utilisateurs::class, 'id_agent', 'id_utilisateur');
    }
}
