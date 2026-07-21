<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incidents;
use Illuminate\Support\Facades\Auth;

class Tableau_de_bord_clientController extends Controller
{
    public function index()
    {
        $idUtilisateur = Auth::id();

        $declarationsTotales = Incidents::where('id_utilisateur', $idUtilisateur)->count();

        $resolusCeMois = Incidents::where('id_utilisateur', $idUtilisateur)
            ->where('statut', 'Résolu')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('tableau_de_bord_client', compact(
            'declarationsTotales',
            'resolusCeMois'
        ));
    }
}