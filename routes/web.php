<?php

use App\Http\Controllers\JoueurController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/recits', function () {
    return view('recits');
});

Route::resource('joueurs', JoueurController::class);