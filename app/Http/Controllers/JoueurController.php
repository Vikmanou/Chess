<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreerJoueurRequest;
use App\Http\Requests\ModifierJoueurRequest;
use App\Models\Game;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class JoueurController extends Controller
{
    public function index(): View
    {
        $joueurs = User::query()
            ->orderByDesc('elo')
            ->orderBy('id')
            ->paginate(10);

        return view('joueurs.index', compact('joueurs'));
    }

    public function create(): View
    {
        return view('joueurs.create');
    }

    public function store(CreerJoueurRequest $request): RedirectResponse
    {
        $joueur = User::create($request->validated());

        return redirect()->route('joueurs.show', $joueur)
            ->with('status', 'Joueur créé.');
    }

    public function show(User $joueur): View
    {
        $parties = Game::query()
            ->with('whitePlayer:id,username', 'blackPlayer:id,username')
            ->where('white_player_id', $joueur->id)
            ->orWhere('black_player_id', $joueur->id)
            ->latest('started_at')
            ->get();

        return view('joueurs.show', [
            'joueur' => $joueur->load('eloHistories'),
            'parties' => $parties,
        ]);
    }

    public function edit(User $joueur): View
    {
        return view('joueurs.edit', compact('joueur'));
    }

    public function update(ModifierJoueurRequest $request, User $joueur): RedirectResponse
    {
        $joueur->update($request->validated());

        return redirect()->route('joueurs.show', $joueur)
            ->with('status', 'Profil modifié.');
    }

    public function destroy(User $joueur): RedirectResponse
    {
        $aDesParties = Game::query()
            ->where('white_player_id', $joueur->id)
            ->orWhere('black_player_id', $joueur->id)
            ->exists();

        if ($aDesParties) {
            return redirect()->route('joueurs.show', $joueur)
                ->with('status', 'Un joueur ayant des parties ne peut pas être supprimé.');
        }

        $joueur->delete();

        return redirect()->route('joueurs.index')
            ->with('status', 'Joueur supprimé.');
    }
}
