<?php

use App\Http\Controllers\JoueurController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('joueurs', JoueurController::class)->only(['index', 'show']);