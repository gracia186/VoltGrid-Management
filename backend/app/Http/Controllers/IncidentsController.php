<?php

namespace App\Http\Controllers;
use App\Models\Incidents;
use App\Models\ActionsAdmin;
use Illuminate\Support\Facades\Storage;
use App\Models\Categories;

use Illuminate\Http\Request;

class IncidentsController extends Controller
{
public function show($id)
{
    $incident = Incidents::with(['utilisateur','categorie'])
        ->where('id_incident', $id)
        ->firstOrFail();

    $categories = Categories::all();

    return view('Details_de_l_incident', compact('incident', 'categories'));
}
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
    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('incidents', 'public');
    }
    
    $incident = Incidents::create([
        'titre' => $request->titre,
        'description' => $request->description,
        'localisation' => $request->localisation,
        'id_categorie' => 
        $request->id_categorie,
        'id_utilisateur' => session('id_utilisateur'),
        'statut' => 'En attente',
        'priorite_incident' => $request->priorite_incident,
        'image' => $imagePath,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
    ]);
    

  
   if ($request->origine == "admin") {
        return redirect('/tableau-de-bord')
            ->with('success', 'Incident déclaré avec succès.');
    }
   return redirect('/tableau-de-bord-client')->with('success', 'Votre incident a été enregistré avec succès.');
}



public function edit($id)
{
    $incident = Incidents::findOrFail($id);

    return view('modifier_statut_incident', compact('incident'));
}
public function resoudre($id)
{
    $incident = Incidents::findOrFail($id);

    $incident->statut = "Résolu";
    $incident->save();
    ActionsAdmin::create([
        'id_utilisateur' => session('id_utilisateur'),
        'action' => "Résolution de l'incident #".$incident->id_incident
    ]);

    return redirect()->back()->with('success', 'Incident résolu avec succès.');
}
public function update(Request $request, $id)
{
    $incident = Incidents::findOrFail($id);

    $incident->statut = $request->statut;

    $incident->save();
        // Enregistrer l'action de l'administrateur
    ActionsAdmin::create([
        'id_utilisateur' => session('id_utilisateur'),
        'action' => "Modification du statut de l'incident #".$incident->id_incident." en ".$incident->statut
    ]);


    session()->flash('success', 'Vos modifications ont bien été enregistrées.');

    return redirect('/tableau-de-bord');
    
}
public function destroy($id)
{
    $incident = Incidents::findOrFail($id);
     // Enregistrer l'action de suppression
    ActionsAdmin::create([
        'id_utilisateur' => session('id_utilisateur'),
        'action' => "Suppression de l'incident #".$incident->id_incident
    ]);


    // Supprime l'image associée si elle existe
    if ($incident->image) {
        Storage::disk('public')->delete($incident->image);
    }

    $incident->delete();

    return redirect('/tableau-de-bord')
        ->with('success', 'Incident supprimé avec succès.');
}
public function createAdmin()
{
    $categories = Categories::all();

    return view('declarer_admin', compact('categories'));
}
}
