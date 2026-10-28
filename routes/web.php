<?php

use App\Http\Controllers\JoueurController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/recits', function () {
    return view('recits');
});

Route::delete('/joueurs/{joueur}/image', [JoueurController::class, 'destroyImage'])
    ->name('joueurs.image.destroy');

Route::resource('joueurs', JoueurController::class);
