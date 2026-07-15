<?php

namespace App\Http\Controllers;
use App\Models\Incidents;

use Illuminate\Http\Request;

class IncidentsController extends Controller
{
    public function create()
{
    return view('Declarer_un_incident');
}

public function store(Request $request)
{
    
    $request->validate([
        'titre' => 'required',
        'description' => 'required',
        'localisation' => 'required',
        'id_categorie' => 'required',
    ]);

    Incidents::create([
        'titre' => $request->titre,
        'description' => $request->description,
        'localisation' => $request->localisation,
        'id_categorie' => 
        $request->id_categorie,
        'id_utilisateur' => session('id_utilisateur'),
        'statut' => 'En attente',
        'priorite_incident' => $request->priorite_incident,
         
       
    ]);

    return redirect('/tableau-de-bord-client')
           ->with('success', 'Incident déclaré avec succès.');
}
   
}
