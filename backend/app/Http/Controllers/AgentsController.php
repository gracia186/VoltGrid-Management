<?php

namespace App\Http\Controllers;
use App\Models\Incidents;
use Illuminate\Support\Facades\Auth;
use App\Models\Utilisateurs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AgentsController extends Controller
{

    public function index()
    {
        $agents = Utilisateurs::where('role', 'agent')
            ->paginate(10);

        return view('gestion_des_agents', compact('agents'));
    }


    public function destroy($id)
    {
        $agent = Utilisateurs::findOrFail($id);

        $agent->delete();

        return redirect('/gestion-des-agents')
            ->with('success', 'Agent supprimé avec succès.');
    }


    public function edit($id)
    {
        $agent = Utilisateurs::findOrFail($id);

        return view('modifier_agent', compact('agent'));
    }
public function store(Request $request)
{
    $request->validate(
        [
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:utilisateurs,email',
            'mot_de_passe' => 'required|min:8|confirmed',
        ],
        [
            'email.unique' => 'Cet email est déjà utilisé par un autre utilisateur.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'mot_de_passe.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ]
    );


    Utilisateurs::create([
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'mot_de_passe' => Hash::make($request->mot_de_passe),
        'role' => 'agent',
    ]);


    return redirect('/gestion-des-agents')
        ->with('success', 'Agent ajouté avec succès.');
}
    public function create()
    {
        return view('ajouter_agent');
    }
    public function update(Request $request, $id)
{
    
    $agent = Utilisateurs::findOrFail($id);

    $request->validate([
        'nom' => 'required',
        'prenom' => 'required',
        'email' => 'required|email|unique:utilisateurs,email,' . $id . ',id_utilisateur',
        'mot_de_passe' => 'nullable|min:8|confirmed',
    ], [
        'nom.required' => 'Le nom est obligatoire.',
        'prenom.required' => 'Le prénom est obligatoire.',
        'email.required' => 'L\'email est obligatoire.',
        'email.email' => 'Veuillez saisir une adresse email valide.',
        'email.unique' => 'Cet email est déjà utilisé par un autre utilisateur.',
        'mot_de_passe.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        'mot_de_passe.confirmed' => 'Les deux mots de passe ne correspondent pas.',
    ]);

    $agent->nom = $request->nom;
    $agent->prenom = $request->prenom;
    $agent->email = $request->email;

    // Modifier le mot de passe seulement si un nouveau a été saisi
    if ($request->filled('mot_de_passe')) {
        $agent->mot_de_passe = Hash::make($request->mot_de_passe);
    }
    

    $agent->save();

    return redirect('/gestion-des-agents')
        ->with('success', 'Agent modifié avec succès.');
}
public function dashboard()
{
    $incidents = Incidents::where('id_agent', Auth::id())->get();

    $incidentsEnAttente = Incidents::where('id_agent', Auth::id())
        ->where('statut', 'En attente')
        ->count();

    $incidentsEnCours = Incidents::where('id_agent', Auth::id())
        ->where('statut', 'En cours')
        ->count();

    $incidentsRésolus = Incidents::where('id_agent', Auth::id())
        ->where('statut', 'Résolu')
        ->count();


    return view('tableau_de_bord_agent_technique', compact(
        'incidents',
        'incidentsEnAttente',
        'incidentsEnCours',
        'incidentsRésolus'
    ));

    return view('tableau_de_bord_agent_technique', compact('incidents'));
}


}