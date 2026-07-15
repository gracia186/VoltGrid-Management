<?php
use App\Http\Controllers\CategoriesController;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UtilisateursController;
use App\Http\Controllers\IncidentsController;

Route::get('/', function () {
    return view('page_de_connexion');
});

Route::get('/tableau-de-bord', function () {
    return view('tableau_de_bord');
});

Route::get('/tableau-de-bord-client', function () {
    return view('tableau_de_bord_client');
});

Route::get('/tableau-de-bord-agent-technique', function () {
    return view('tableau_de_bord_agent_technique');
});

Route::get('/connexion', [UtilisateursController::class, 'login']);

Route::post('/connexion', [UtilisateursController::class, 'authentifier']);



Route::get('/inscription', [UtilisateursController::class, 'create']);


Route::post('/inscription', [UtilisateursController::class, 'store']);
Route::get('/tableau-de-bord-client', function () {
    return view('tableau_de_bord_client');
});

Route::get('/declarer-incident', [IncidentsController::class, 'create']);


Route::get('/categories', [CategoriesController::class, 'index']);
Route::get('/profil-client', function () {
    return view('profil_client');
});
Route::post('/declarer-incident', [IncidentsController::class, 'store']);
Route::post('/deconnexion', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/connexion');
})->name('deconnexion');