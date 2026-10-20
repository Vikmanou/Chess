<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>Créer un compte</title>
</head>

<body>
    <nav>
        <a href="{{ route('joueurs.index') }}">Retour au classement</a>
    </nav>

    <h1>Créer un compte</h1>
    <form method="post" action="{{ route('joueurs.store') }}">
        @include('joueurs._form', ['joueur' => null])
    </form>
</body>

</html>