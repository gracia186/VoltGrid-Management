<?php
namespace App\Http\Controllers;
use App\Models\Utilisateurs;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class UtilisateursController extends Controller
{
   public function inscrire(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'mot_de_passe' => 'required',
    ], [
        'email.required' => 'L\'email est obligatoire.',
        'email.email' => 'Veuillez entrer un email valide.',
        'mot_de_passe.required' => 'Le mot de passe est obligatoire.',
    ]);

    $utilisateur = Utilisateurs::where('email', $request->email)->first();

    if (!$utilisateur) {
        return back()->with('erreur', 'Cet email n\'existe pas.');
    }

    if (!Hash::check($request->mot_de_passe, $utilisateur->mot_de_passe)) {
    return back()->with('erreur', 'Mot de passe incorrect.');
}

    // On enregistre la session AVANT la redirection
    session([
        'id_utilisateur' => $utilisateur->id_utilisateur,
        'nom' => $utilisateur->nom,
        'role' => $utilisateur->role
    ]);

    if ($utilisateur->role == 'client') {
        return redirect('/tableau-de-bord-client');
    }

    if ($utilisateur->role == 'admin') {
        return redirect('/tableau-de-bord');
    }
}
public function create()
{
    return view('inscription');
}
public function login()
{
    return view('page_de_connexion');
}
public function store(Request $request)
{
    $request->validate([
        'nom' => 'required',
        'prenom' => 'required',
        'email' => 'required|email|unique:utilisateurs,email',
        'mot_de_passe' => 'required|min:6|confirmed',
    ], 
     [
    'mot_de_passe.confirmed' => 'Les deux mots de passe ne correspondent pas.',
    'mot_de_passe.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
],
    [
        'nom.required' => 'Le nom est obligatoire.',
        'prenom.required' => 'Le prénom est obligatoire.',
        'email.required' => 'L\'email est obligatoire.',
        'email.email' => 'Veuillez entrer un email valide.',
        'email.unique' => 'Cet email existe déjà.',
        'mot_de_passe.required' => 'Le mot de passe est obligatoire.',
        'mot_de_passe.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
    ]);

    Utilisateurs::create([
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'mot_de_passe' => bcrypt($request->mot_de_passe),
        'role' => 'client',
    ]);

    return redirect('/connexion');
}


public function authentifier(Request $request)
{
    $utilisateur = Utilisateurs::where('email', $request->email)->first();
    

    if (!$utilisateur) {
        return back()->withErrors([
            'email' => 'Cet email n\'existe pas.'
        ]);
    }

    if (!Hash::check($request->mot_de_passe, $utilisateur->mot_de_passe)) {
        return back()->withErrors([
            'mot_de_passe' => 'Mot de passe incorrect.'
        ]);
    }

       // Création de la session
    Auth::login($utilisateur);
    
    session([
        'id_utilisateur' => $utilisateur->id_utilisateur,
        'nom' => $utilisateur->nom,
        'role' => $utilisateur->role
    ]);


    // Redirection selon le rôle
    if ($utilisateur->role == 'client') {
        return redirect('/tableau-de-bord-client');
    }

    if ($utilisateur->role == 'admin') {
        return redirect('/tableau-de-bord');
    }
    if ($utilisateur->role == 'agent') {
    return redirect('/tableau-de-bord-agent-technique');
}

    return back()->withErrors([
        'role' => 'Rôle inconnu.'
    ]);
}
public function index()
{
    $utilisateurs = Utilisateurs::paginate(5);

    return view('gestion_des_utilisateurs', compact('utilisateurs'));
}
public function destroy($id)
{
    $utilisateur = Utilisateurs::findOrFail($id);

    $utilisateur->delete();

    return redirect('/gestion-des-utilisateurs')
        ->with('success', 'Utilisateur supprimé avec succès.');
}
public function updateProfil(Request $request)
{

  
    $request->validate([
        'nom' => 'required',
        'prenom' => 'required',
        'email' => 'required|email',
    ]);
    


    $utilisateur = Auth::user();

    $utilisateur->nom = $request->nom;
    $utilisateur->prenom = $request->prenom;
    $utilisateur->email = $request->email;

    $utilisateur->save();

    return redirect()->back()->with('success', 'Profil mis à jour avec succès.');
}
}

        
    
