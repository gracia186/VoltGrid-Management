<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActionsAgent;
use App\Models\Incidents;
use App\Models\ActionsAdmin;

class Tableau_de_bordController extends Controller
{
   public function index(Request $request)
{
    $totalIncidents = Incidents::count();
    $incidentsEnAttente = Incidents::where('statut', 'En attente')->count();
    $incidentsEnCours = Incidents::where('statut', 'En Cours')->count();
    $incidentsRésolus = Incidents::where('statut', 'Résolu')->count();

    $query = Incidents::with(['utilisateur', 'categorie']);

    // Filtre par statut
    if ($request->filled('statut')) {
        $query->where('statut', $request->statut);
    }

    // Recherche
   // Recherche
if ($request->filled('recherche')) {

    $recherche = $request->recherche;

    $query->where(function ($q) use ($recherche) {

        $q->where('titre', 'like', '%' . $recherche . '%')
          ->orWhere('description', 'like', '%' . $recherche . '%')
          ->orWhere('localisation', 'like', '%' . $recherche . '%')
          ->orWhere('statut', 'like', '%' . $recherche . '%')

          // Recherche dans la catégorie
          ->orWhereHas('categorie', function ($cat) use ($recherche) {
              $cat->where('libelle_categorie', 'like', '%' . $recherche . '%');
          });

    });
}
    

    $incidents = $query->paginate(10)->withQueryString();
    $activitesRecentes = Incidents::with('utilisateur')
    ->latest()
    ->take(5)
    ->get();
    $actionsAdmin = ActionsAdmin::with('utilisateur')
    ->latest()
    ->take(5)
    ->get();
    $actionsAgent = ActionsAgent::with('agent')
    ->latest()
    ->take(5)
    ->get();

    return view('tableau_de_bord', compact(
        'totalIncidents',
        'incidentsEnAttente',
        'incidentsEnCours',
        'incidentsRésolus',
        'incidents',
        'activitesRecentes',
        'actionsAdmin',
        'actionsAgent'
    ));
}
}
