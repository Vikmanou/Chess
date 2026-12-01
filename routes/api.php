<?php

use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\JoueurController;
use App\Http\Controllers\Api\SessionTokenController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('login', [SessionTokenController::class, 'store'])
    ->middleware('throttle:6,1');

Route::post('logout', [SessionTokenController::class, 'destroy'])
    ->middleware('auth:sanctum');

Route::get('/me', function (Request $request) {
    $user = $request->user();

    return response()->json([
        'user' => [
            'name' => $user->username,
        ],
    ]);
})->middleware('auth:sanctum');

Route::apiResource('joueurs', JoueurController::class)
    ->names('api.joueurs')
    ->only(['index', 'show']);

Route::apiResource('joueurs', JoueurController::class)
    ->names('api.joueurs')
    ->only(['store'])
    ->middleware('throttle:6,1');

Route::apiResource('favorites', FavoriteController::class)
    ->names('api.favorites')
    ->only(['index', 'show']);

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::apiResource('joueurs', JoueurController::class)
        ->names('api.joueurs')
        ->only(['update']);

    Route::apiResource('favorites', FavoriteController::class)
        ->names('api.favorites')
        ->only(['store', 'update', 'destroy']);
});