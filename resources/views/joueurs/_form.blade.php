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

<label for="image">Photo de profil (facultative)</label>
<input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="image-help">
<p id="image-help">JPEG, PNG ou WebP, 2 048 Kio maximum. Sans nouveau fichier, la photo actuelle est conservée.</p>
@error('image') <p>{{ $message }}</p> @enderror

@if ($joueur?->image_path)
    <img class="profile-image" src="{{ Storage::disk('public')->url($joueur->image_path) }}" alt="Photo de profil de {{ $joueur->username }}">
    <button type="submit" form="delete-image">🗑 Supprimer la photo</button>
@endif

<button type="submit">Enregistrer</button>
