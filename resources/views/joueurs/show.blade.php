<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>{{ $joueur->username }}</title>
</head>

<body>
    @if (session('status')) <p>{{ session('status') }}</p> @endif

    <h1>{{ $joueur->username }}</h1>
    @if ($joueur->image_path)
        <img class="profile-image" src="{{ Storage::disk('public')->url($joueur->image_path) }}" alt="Photo de profil de {{ $joueur->username }}">
    @endif
    <p>ELO : {{ $joueur->elo }}</p>
    <p>Parties jouées : {{ $parties->whereNotNull('ended_at')->count() }}</p>

    <p><a href="{{ route('joueurs.edit', $joueur) }}">Modifier</a></p>
    <form method="post" action="{{ route('joueurs.destroy', $joueur) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Supprimer</button>
    </form>

    <h2>Évolution de l'ELO</h2>
    @forelse ($joueur->eloHistories as $historique)
        <p>{{ $historique->created_at }} : {{ $historique->elo_before }} → {{ $historique->elo_after }}</p>
    @empty
        <p>Aucune évolution enregistrée.</p>
    @endforelse

    <h2>Parties récentes</h2>
    @forelse ($parties as $partie)
        <article>
            <h3>{{ $partie->whitePlayer->username }} (blancs) contre {{ $partie->blackPlayer->username }} (noirs)</h3>
            <p>Début : {{ $partie->started_at }}</p>
            <p>Fin : {{ $partie->ended_at ?? 'En cours' }}</p>
        </article>
    @empty
        <p>Aucune partie jouée.</p>
    @endforelse
</body>

</html>
