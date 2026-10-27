<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>Joueurs</title>
</head>

<body>
    @if (session('status')) <p>{{ session('status') }}</p> @endif

    <h1>Classement des joueurs</h1>
    <p><a href="{{ route('joueurs.create') }}">Créer un compte</a></p>

    @forelse ($joueurs as $joueur)
        <article>
            <h2><a href="{{ route('joueurs.show', $joueur) }}">{{ $joueur->username }}</a></h2>
            <p>ELO : {{ $joueur->elo }}</p>
        </article>
    @empty
        <p>Aucun joueur inscrit.</p>
    @endforelse

    {{ $joueurs->links() }}
</body>

</html>