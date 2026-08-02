<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
   public function incidents()
{
    return $this->hasMany(Incidents::class, 'id_categorie', 'id_categorie');
}
        protected $primaryKey = 'id_categorie';

        protected $fillable = [
            'nom',
            'libelle_categorie'
        ];
        protected $table = 'categories';
        public $timestamps = false;

}
