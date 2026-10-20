<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>Joueurs</title>
</head>

<body>
    <nav>
        <a href="{{ route('joueurs.index') }}">Joueurs</a>
        <a href="{{ route('joueurs.create') }}">Créer un compte</a>
        <a href="{{ route('recits') }}">Récits</a>
    </nav>

    @if (session('status'))
        <p class="statut">{{ session('status') }}</p>
    @endif

    <h1>Classement des joueurs</h1>

    @if ($joueurs->isEmpty())
        <p>Aucun joueur inscrit.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Joueur</th>
                    <th>ELO</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($joueurs as $joueur)
                    <tr>
                        <td>{{ $joueurs->firstItem() + $loop->index }}</td>
                        <td><a href="{{ route('joueurs.show', $joueur) }}">{{ $joueur->username }}</a></td>
                        <td>{{ $joueur->elo }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{ $joueurs->links() }}
</body>

</html>