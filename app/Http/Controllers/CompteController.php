<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CompteController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();

        $parties = Game::query()
            ->with('whitePlayer:id,username', 'blackPlayer:id,username')
            ->where('white_player_id', $user->id)
            ->orWhere('black_player_id', $user->id)
            ->latest('started_at')
            ->get();

        return view('account.show', [
            'user' => $user,
            'parties' => $parties,
        ]);
    }
}
