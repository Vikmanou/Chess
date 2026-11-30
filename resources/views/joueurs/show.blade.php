@extends('layouts.app')

@section('title', $joueur->username)

@section('content')

<h1>{{ $joueur->username }}</h1>
@if ($joueur->image_path)
    <img class="profile-image" src="{{ Storage::disk(config('filesystems.uploads'))->url($joueur->image_path) }}" alt="{{ __('interface.image_alt', ['username' => $joueur->username]) }}">
@endif
<p>ELO : {{ $joueur->elo }}</p>
<p>{{ __('interface.games_played', ['count' => $parties->whereNotNull('ended_at')->count()]) }}</p>

@can('update', $joueur)
    <p><a href="{{ route('joueurs.edit', $joueur) }}">{{ __('interface.edit') }}</a></p>
@endcan
@can('delete', $joueur)
    <form method="post" action="{{ route('joueurs.destroy', $joueur) }}">
        @csrf
        @method('DELETE')
        <button type="submit">{{ __('interface.delete') }}</button>
    </form>
@endcan

<h2>{{ __('interface.elo_history') }}</h2>
@forelse ($joueur->eloHistories as $historique)
    <p>{{ $historique->created_at }} : {{ $historique->elo_before }} → {{ $historique->elo_after }}</p>
@empty
    <p>{{ __('interface.no_elo_history') }}</p>
@endforelse

<h2>{{ __('interface.recent_games') }}</h2>
@forelse ($parties as $partie)
    <article>
        <h3>{{ __('interface.game_players', ['white' => $partie->whitePlayer->username, 'black' => $partie->blackPlayer->username]) }}</h3>
        <p>{{ __('interface.game_start', ['date' => $partie->started_at]) }}</p>
        <p>{{ __('interface.game_end', ['date' => $partie->ended_at ?? __('interface.in_progress')]) }}</p>
    </article>
@empty
    <p>{{ __('interface.no_games') }}</p>
@endforelse
@endsection
