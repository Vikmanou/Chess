@csrf
<label for="username">Nom d'utilisateur</label>
<input id="username" name="username" value="{{ old('username', $joueur?->username) }}">
@error('username') <p class="erreur">{{ $message }}</p> @enderror

<label for="email">Courriel</label>
<input id="email" name="email" type="email" value="{{ old('email', $joueur?->email) }}">
@error('email') <p class="erreur">{{ $message }}</p> @enderror

@if ($joueur === null)
    <label for="password">Mot de passe</label>
    <input id="password" name="password" type="password">
    @error('password') <p class="erreur">{{ $message }}</p> @enderror

    <label for="password_confirmation">Confirmer le mot de passe</label>
    <input id="password_confirmation" name="password_confirmation" type="password">
@endif

<p><button type="submit">Enregistrer</button></p>