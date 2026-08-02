<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ActionsAgent;
use App\Models\Incidents;
use App\Models\Utilisateurs;
use App\Models\ActionsAdmin;
use Illuminate\Support\Facades\Storage;
use App\Models\Categories;
use Illuminate\Support\Facades\Auth;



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
       'id_utilisateur' => auth()->check() ? auth()->id() : null,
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
    ActionsAgent::create([
    'id_agent' => Auth::id(),
    'action' => 'A marqué comme résolu l\'incident "' . $incident->titre . '"'
]);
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
public function createInvite()
{
    $categories = \App\Models\Categories::all();

    return view('declarer_invite', compact('categories'));
}
public function storeInvite(Request $request)
{
    $request->validate ([
        
    'titre' => 'nullable|string|max:255',
    'localisation' => 'nullable|string|max:255',
    'description' => 'required|string',

    'priorite_incident' => 'nullable',
    'id_categorie' => 'nullable',

    'nom' => 'required',
    'prenom' => 'required',
    'telephone' => 'required',
        'image' => 'nullable|image'
    
        
    ]);
     $idCategorie = $request->id_categorie ?? 4;
    $priorite = $request->priorite_incident ?? 'Autre';

    $image = null;

    if ($request->hasFile('image')) {
        $image = $request->file('image')->store('incidents', 'public');
    }

    $latitude = $request->latitude;
    $longitude = $request->longitude;
    $priorite = $request->priorite_incident ?? 'Moyenne';
    $categorie = $request->id_categorie ?? 4;
    Incidents::create([
        'priorite_incident' => $priorite,
        'id_categorie' => $idCategorie,
        'titre' => $request->titre,
        'localisation' => $request->localisation,
        'priorite_incident' => $request->priorite_incident,
        'description' => $request->description,
        'image' => $image,
        'statut' => 'En attente',
        'id_utilisateur' => null,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'nom_declarant' => $request->nom,
        'prenom_declarant' => $request->prenom,
        'telephone_declarant' => $request->telephone,
        'reference_invite' => 'INV-' . str_pad(Incidents::count() + 1, 4, '0', STR_PAD_LEFT),
    ]);


    return redirect()
        ->route('incident.invite')
        ->with('success', 'Votre incident a été déclaré avec succès.');
}
public function affecterAgent($id)
{
    $incident = Incidents::where('id_incident', $id)->firstOrFail();

    $agents = Utilisateurs::where('role', 'agent')->get();

    return view('affecter_agent', compact('incident', 'agents'));
}
public function storeAffectationAgent(Request $request, $id)
{
    $incident = Incidents::where('id_incident', $id)->firstOrFail();

    $incident->id_agent = $request->id_agent;
    $incident->save();

    return redirect()
        ->route('tableau-de-bord')
        ->with('success', 'Agent affecté avec succès.');
}
public function caracteristiques($id)
{
    $incident = Incidents::with(['utilisateur', 'categorie', 'agent'])
        ->where('id_incident', $id)
        ->firstOrFail();

    return view('caracteristiques_incident', compact('incident'));
}
}
