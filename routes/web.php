<?php

use App\Http\Controllers\JoueurController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/recits', 'recits')->name('recits');

Route::resource('joueurs', JoueurController::class);