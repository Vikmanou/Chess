@extends('layouts.app')

@section('title', __('interface.account'))

@section('content')
<h1>{{ __('interface.account_title', ['username' => $user->username]) }}</h1>
<p>{{ __('interface.email') }} : {{ $user->email }}</p>
<p>ELO : {{ $user->elo }}</p>
<p>{{ __('interface.role') }} : {{ __('interface.role_'.$user->role) }}</p>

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
