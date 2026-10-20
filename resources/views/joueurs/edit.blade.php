<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>Modifier le profil</title>
</head>

<body>
    <h1>Modifier le profil</h1>
    <form method="post" action="{{ route('joueurs.update', $joueur) }}">
        @method('PATCH')
        @include('joueurs._form')
    </form>
</body>

</html>