<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerJoueurApiRequest;
use App\Http\Requests\ModifierJoueurApiRequest;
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

    public function store(EnregistrerJoueurApiRequest $request)
    {
        $joueur = User::create($request->validated());

        return (new JoueurResource($joueur->refresh()))
            ->response()
            ->setStatusCode(201);
    }

    public function update(ModifierJoueurApiRequest $request, User $joueur): JoueurResource
    {
        $joueur->update($request->validated());

        return new JoueurResource($joueur);
    }
}
