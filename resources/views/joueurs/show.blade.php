<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>{{ $joueur->username }}</title>
</head>

<body>
    <nav>
        <a href="{{ route('joueurs.index') }}">Retour au classement</a>
    </nav>

    @if (session('status'))
        <p class="statut">{{ session('status') }}</p>
    @endif

    <h1>{{ $joueur->username }}</h1>
    <p>ELO : <strong>{{ $joueur->elo }}</strong></p>
    <p>Membre depuis : {{ $joueur->created_at->format('Y-m-d') }}</p>
    <p>Parties jouées : {{ $parties->count() }}</p>

    <p><a href="{{ route('joueurs.edit', $joueur) }}">Modifier le profil</a></p>
    <form method="post" action="{{ route('joueurs.destroy', $joueur) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Supprimer</button>
    </form>

    <section>
        <h2>Évolution de l'ELO</h2>

        @if ($joueur->eloHistories->isEmpty())
            <p>Aucune évolution enregistrée.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Avant</th>
                        <th>Après</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($joueur->eloHistories as $historique)
                        <tr>
                            <td>{{ $historique->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $historique->elo_before }}</td>
                            <td>{{ $historique->elo_after }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <section>
        <h2>Parties récentes</h2>

        @if ($parties->isEmpty())
            <p>Aucune partie jouée.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Blanc</th>
                        <th>Noir</th>
                        <th>Début</th>
                        <th>Fin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($parties as $partie)
                        <tr>
                            <td>{{ $partie->whitePlayer->username }}</td>
                            <td>{{ $partie->blackPlayer->username }}</td>
                            <td>{{ $partie->started_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $partie->ended_at?->format('Y-m-d H:i') ?? 'En cours' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
</body>

</html>