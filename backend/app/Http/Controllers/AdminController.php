<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function profil()
    {
        $admin = Auth::user();

        return view('profil_administrateur', compact('admin'));
    }


    public function edit()
    {
        $admin = Auth::user();

        return view('modifier_profil_administrateur', compact('admin'));
    }


   public function update(Request $request)
{
    $admin = Auth::user();

    $request->validate([
        'nom' => 'required',
        'prenom' => 'required',
        'email' => 'required|email|unique:utilisateurs,email,' . $admin->id_utilisateur . ',id_utilisateur',
    ]);

    $admin->nom = $request->nom;
    $admin->prenom = $request->prenom;
    $admin->email = $request->email;

    $admin->save();
    

    return redirect()
        ->route('admin.profil')
        ->with('success', 'Profil modifié avec succès.');
}
}