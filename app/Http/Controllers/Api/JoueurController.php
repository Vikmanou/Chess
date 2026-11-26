<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JoueurResource;
use App\Models\User;

class JoueurController extends Controller
{
    public function index()
    {
        $joueurs = User::query()
            ->orderByDesc('elo')
            ->orderBy('id')
            ->paginate(10);

        return JoueurResource::collection($joueurs);
    }

    public function show(User $joueur): JoueurResource
    {
        return new JoueurResource($joueur);
    }
}
