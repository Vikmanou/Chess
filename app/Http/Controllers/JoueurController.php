<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;

class JoueurController extends Controller
{
    public function index(): View
    {
        $joueurs = User::query()
            ->select('id', 'username', 'elo')
            ->orderByDesc('elo')
            ->orderBy('username')
            ->paginate(10);

        return view('joueurs.index', compact('joueurs'));
    }

    public function show(User $joueur): View
    {
        $parties = $joueur->games()
            ->with('whitePlayer:id,username', 'blackPlayer:id,username')
            ->latest('started_at')
            ->get();

        return view('joueurs.show', [
            'joueur' => $joueur->load(['eloHistories' => fn ($requete) => $requete->latest()]),
            'parties' => $parties,
        ]);
    }
}