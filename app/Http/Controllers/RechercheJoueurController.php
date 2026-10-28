<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RechercheJoueurController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:50'],
            'elo_min' => ['nullable', 'integer', 'min:0', 'max:32767'],
            'elo_max' => ['nullable', 'integer', 'min:0', 'max:32767', ...($request->filled('elo_min') ? ['gte:elo_min'] : [])],
        ]);

        $joueurs = User::query()
            ->where('username', 'like', '%'.$data['q'].'%')
            ->when(isset($data['elo_min']), fn ($query) => $query->where('elo', '>=', $data['elo_min']))
            ->when(isset($data['elo_max']), fn ($query) => $query->where('elo', '<=', $data['elo_max']))
            ->orderByDesc('elo')
            ->orderBy('id')
            ->limit(8)
            ->get(['id', 'username', 'elo']);

        return response()->json([
            'data' => $joueurs->map(fn (User $joueur) => [
                'id' => $joueur->id,
                'label' => __('interface.search_player', ['username' => $joueur->username, 'elo' => $joueur->elo]),
                'url' => route('joueurs.show', $joueur),
            ]),
        ]);
    }
}
