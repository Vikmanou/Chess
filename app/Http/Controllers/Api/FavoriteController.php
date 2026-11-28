<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerFavoriteApiRequest;
use App\Http\Resources\FavoriteResource;
use App\Models\Favorite;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::query()
            ->with('user:id,username', 'game')
            ->latest()
            ->paginate(10);

        return FavoriteResource::collection($favorites);
    }

    public function store(EnregistrerFavoriteApiRequest $request)
    {
        $favorite = $request->user()->favorites()->create($request->validated());

        return (new FavoriteResource($favorite->load('user:id,username', 'game')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Favorite $favorite): FavoriteResource
    {
        return new FavoriteResource($favorite->load('user:id,username', 'game'));
    }

    public function update(EnregistrerFavoriteApiRequest $request, Favorite $favorite): FavoriteResource
    {
        $favorite->update($request->validated());

        return new FavoriteResource($favorite->load('user:id,username', 'game'));
    }

    public function destroy(Favorite $favorite): Response
    {
        Gate::authorize('delete', $favorite);

        $favorite->delete();

        return response()->noContent();
    }
}
