<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function index()
    {
        $categories = Categories::paginate(10);

        return view('gestion_des_categories', compact('categories'));
    }
    public function create()
{
    return view('ajouter_categorie');
}
    public function store(Request $request)
    {
        $request->validate([
            'libelle_categorie' => 'required',
        ]);

        Categories::create([
           'libelle_categorie' => $request->libelle_categorie,
        ]);

        return redirect('/gestion-des-categories')
            ->with('success', 'Catégorie ajoutée avec succès.');
    }
    public function destroy($id)
{
    $categorie = Categories::findOrFail($id);

    $categorie->delete();

    return redirect('/gestion-des-categories')
        ->with('success', 'Catégorie supprimée avec succès.');
}
}
