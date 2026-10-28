<?php

use App\Http\Controllers\JoueurController;
use App\Http\Controllers\RechercheJoueurController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/recits', function () {
    return view('recits');
});

Route::post('/langue', function (Request $request) {
    $data = $request->validate([
        'locale' => ['required', Rule::in(['fr', 'en'])],
    ]);

    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');

Route::delete('/joueurs/{joueur}/image', [JoueurController::class, 'destroyImage'])
    ->name('joueurs.image.destroy');

Route::get('/recherche/joueurs', RechercheJoueurController::class)
    ->name('recherche.joueurs');

Route::resource('joueurs', JoueurController::class);
