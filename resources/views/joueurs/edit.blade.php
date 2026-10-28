<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>Modifier le profil</title>
</head>

<body>
    @if (session('status')) <p>{{ session('status') }}</p> @endif
    <h1>Modifier le profil</h1>
    <form method="post" action="{{ route('joueurs.update', $joueur) }}" enctype="multipart/form-data">
        @method('PATCH')
        @include('joueurs._form')
    </form>
    @if ($joueur->image_path)
        <form id="delete-image" method="post" action="{{ route('joueurs.image.destroy', $joueur) }}">
            @csrf
            @method('DELETE')
        </form>
    @endif
</body>

</html>
