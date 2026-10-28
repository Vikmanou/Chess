@extends('layouts.app')

@section('title', __('interface.players'))

@section('content')

<h1>{{ __('interface.leaderboard') }}</h1>
<p><a href="{{ route('joueurs.create') }}">{{ __('interface.create_account') }}</a></p>

<section class="search" aria-labelledby="search-label">
    <label id="search-label" for="search">{{ __('interface.search') }}</label>
    <input id="search" type="search" autocomplete="off" maxlength="50" aria-describedby="search-help"
           data-search-url="{{ route('recherche.joueurs') }}"
           data-searching="{{ __('interface.searching') }}"
           data-empty="{{ __('interface.no_results') }}"
           data-count="{{ __('interface.results') }}"
           data-error="{{ __('interface.search_error') }}"
           data-invalid="{{ __('interface.search_invalid') }}">
    <p id="search-help">{{ __('interface.search_help') }}</p>
    <div class="search-filters">
        <div>
            <label for="elo-min">{{ __('interface.elo_min') }}</label>
            <input id="elo-min" type="number" min="0" max="32767" step="1">
        </div>
        <div>
            <label for="elo-max">{{ __('interface.elo_max') }}</label>
            <input id="elo-max" type="number" min="0" max="32767" step="1">
        </div>
    </div>
    <p id="search-status" role="status" aria-live="polite"></p>
    <ul id="search-results"></ul>
</section>

@forelse ($joueurs as $joueur)
    <article>
        <h2><a href="{{ route('joueurs.show', $joueur) }}">{{ $joueur->username }}</a></h2>
        <p>ELO : {{ $joueur->elo }}</p>
    </article>
@empty
    <p>{{ __('interface.no_players') }}</p>
@endforelse

{{ $joueurs->links() }}
@endsection

@push('scripts')
    <script src="{{ asset('js/recherche.js') }}" defer></script>
@endpush
