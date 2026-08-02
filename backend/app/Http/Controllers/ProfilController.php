<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateurs;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
   public function client()
{
    $utilisateur = Utilisateurs::find(Auth::id());

    return view('profil_client', compact('utilisateur'));
}
}