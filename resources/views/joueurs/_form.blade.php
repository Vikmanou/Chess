@csrf
<label for="username">Nom d'utilisateur</label>
<input id="username" name="username" value="{{ old('username', $joueur?->username) }}">
@error('username') <p>{{ $message }}</p> @enderror

<label for="email">Courriel</label>
<input id="email" name="email" value="{{ old('email', $joueur?->email) }}">
@error('email') <p>{{ $message }}</p> @enderror

@if ($joueur === null)
    <label for="password">Mot de passe</label>
    <input id="password" name="password" type="password">
    @error('password') <p>{{ $message }}</p> @enderror
@endif

<button type="submit">Enregistrer</button>