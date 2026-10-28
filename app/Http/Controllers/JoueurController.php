<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreerJoueurRequest;
use App\Http\Requests\ModifierJoueurRequest;
use App\Models\Game;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Throwable;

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
        $data = $request->safe()->except('image');
        $path = $request->file('image')?->store('joueurs', 'public');

        try {
            $joueur = User::create([
                ...$data,
                'image_path' => $path,
            ]);
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            throw $exception;
        }

        return redirect()->route('joueurs.show', $joueur)
            ->with('status', __('interface.player_created'));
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
        $data = $request->safe()->except('image');
        $newPath = $request->file('image')?->store('joueurs', 'public');
        $oldPath = $joueur->image_path;

        try {
            $joueur->update([
                ...$data,
                ...($newPath ? ['image_path' => $newPath] : []),
            ]);
        } catch (Throwable $exception) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            throw $exception;
        }

        if ($newPath && $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('joueurs.show', $joueur)
            ->with('status', __('interface.profile_updated'));
    }

    public function destroy(User $joueur): RedirectResponse
    {
        $aDesParties = Game::query()
            ->where('white_player_id', $joueur->id)
            ->orWhere('black_player_id', $joueur->id)
            ->exists();

        if ($aDesParties) {
            return redirect()->route('joueurs.show', $joueur)
                ->with('status', __('interface.player_has_games'));
        }

        $path = $joueur->image_path;
        $joueur->delete();

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()->route('joueurs.index')
            ->with('status', __('interface.player_deleted'));
    }

    public function destroyImage(User $joueur): RedirectResponse
    {
        $path = $joueur->image_path;
        $joueur->update(['image_path' => null]);

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()->route('joueurs.edit', $joueur)
            ->with('status', __('interface.image_deleted'));
    }
}
