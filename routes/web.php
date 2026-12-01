<?php

use App\Http\Controllers\AdministrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\JoueurController;
use App\Http\Controllers\RechercheJoueurController;
use App\Http\Middleware\EnsureManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', [JoueurController::class, 'index'])->name('home');

Route::view('/app/{path?}', 'spa')
    ->where('path', '.*')
    ->name('spa');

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
    ->middleware('auth')->name('joueurs.image.destroy');

Route::get('/recherche/joueurs', RechercheJoueurController::class)
    ->name('recherche.joueurs');

Route::get('/inscription', [InscriptionController::class, 'create'])
    ->middleware('guest')->name('register');
Route::post('/inscription', [InscriptionController::class, 'store'])
    ->middleware('guest')->name('register.store');

Route::get('/connexion', [AuthController::class, 'create'])
    ->middleware('guest')->name('login');
Route::post('/connexion', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:6,1'])->name('login.store');
Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::get('/compte', [CompteController::class, 'show'])
    ->middleware('auth')->name('account.show');

Route::middleware(['auth', EnsureManager::class])->group(function () {
    Route::get('/administration', [AdministrationController::class, 'index'])
        ->name('admin.index');
});

Route::resource('joueurs', JoueurController::class)
    ->except(['create', 'store'])
    ->middlewareFor(['edit', 'update', 'destroy'], 'auth');
