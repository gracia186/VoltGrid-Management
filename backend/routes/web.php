<?php
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Tableau_de_bord_clientController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use 
App\Http\Controllers\UtilisateursController;
use App\Http\Controllers\Tableau_de_bordController;
use App\Http\Controllers\IncidentsController;
use App\Http\Controllers\AgentsController;

Route::get('/', function () {
    return view('page_de_connexion');
});
Route::get('/profil-administrateur', [AdminController::class, 'profil'])
    ->name('admin.profil');


Route::get('/modifier-profil-administrateur', [AdminController::class, 'edit'])
    ->name('admin.edit');


Route::patch('/modifier-profil-administrateur', [AdminController::class, 'update'])
    ->name('admin.update-profil');



Route::get('/connexion', [UtilisateursController::class, 'login'])->name('login');

Route::post('/connexion', [UtilisateursController::class, 'authentifier']);



Route::get('/inscription', [UtilisateursController::class, 'create']);


Route::post('/inscription', [UtilisateursController::class, 'store']);



Route::post('/deconnexion', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/connexion');
})->name('deconnexion');




//Protection des pages 
Route::middleware('auth')->group(function (
){


Route::get('/declarer-incident', [IncidentsController::class, 'create']);


Route::get('/categories', [CategoriesController::class, 'index']);
Route::get('/profil-client', function () {
    return view('profil_client');
});
Route::post('/declarer-incident', [IncidentsController::class, 'store']);


Route::get('/gestion-des-incidents', function () {
    return view('gestion_des_incidents');
});
Route::get('/gestion-des-categories', [CategoriesController::class, 'index']);
Route::get('/gestion-des-utilisateurs', [UtilisateursController::class, 'index'])
    ->name('utilisateurs.index');

Route::get('/profil-administrateur', [AdminController::class, 'profil'])
    ->name('admin.profil');


Route::get('/modifier-profil-administrateur', [AdminController::class, 'edit'])
    ->name('admin.edit');

Route::get('/tableau-de-bord', [Tableau_de_bordController::class, 'index'])
    ->name('tableau-de-bord');
Route::get('/tableau-de-bord-client', [Tableau_de_bord_clientController::class, 'index'])
   ->name('tableau-de-bord-client');

Route::get('/tableau-de-bord-agent-technique', function () {
    return view('tableau_de_bord_agent_technique');
});

Route::get('/declarer-admin', [IncidentsController::class, 'createAdmin']);
Route::get('/incidents/{id}', [IncidentsController::class, 'show'])
    ->name('incidents.show');
Route::get('/incidents/{id}/edit', [IncidentsController::class, 'edit'])
    ->name('incidents.edit');
Route::patch('/incidents/{id}/resoudre', [IncidentsController::class, 'resoudre'])
    ->name('incidents.resoudre');
Route::patch('/incidents/{id}', [IncidentsController::class, 'update'])
    ->name('incidents.update');
Route::delete('/incidents/{id}', [IncidentsController::class, 'destroy'])
    ->name('incidents.destroy');
Route::get('/modifier-categorie',function(){
    return view ('modifier_categorie');
});
Route::delete('/categories/{id}', [CategoriesController::class, 'destroy'])
    ->name('categories.destroy');
Route::get('/ajouter-categorie', [CategoriesController::class, 'create'])
    ->name('categories.create');
Route::post('/ajouter-categorie', [CategoriesController::class, 'store'])
    ->name('categories.store');

    

 Route::get('/gestion-des-agents', [AgentsController::class, 'index'])
    ->name('agents.index');


Route::get('/agents/{id}/modifier', [AgentsController::class, 'edit'])
    ->name('agents.edit');


Route::delete('/agents/{id}', [AgentsController::class, 'destroy'])
    ->name('agents.destroy');


Route::post('/ajouter-agent', [AgentsController::class, 'store'])
    ->name('agents.store');
Route::get('/ajouter-agent', [AgentsController::class, 'create'])
    ->name('agents.create');

Route::patch('/agents/{id}', [AgentsController::class, 'update'])
->name('agents.update');
Route::delete('/utilisateurs/{id}', [UtilisateursController::class, 'destroy'])
    ->name('utilisateurs.destroy');

});

