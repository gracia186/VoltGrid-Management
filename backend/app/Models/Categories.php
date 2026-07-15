<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    public function incidents()
        {
            return $this->belongsToMany(
                Incidents::class,
                'appartenir',
                'id_categorie',
                'id_incident'
            );
        }

}
