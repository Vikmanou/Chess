@csrf
<label for="username">{{ __('interface.username') }}</label>
<input id="username" name="username" value="{{ old('username', $joueur?->username) }}">
@error('username') <p>{{ $message }}</p> @enderror

<label for="email">{{ __('interface.email') }}</label>
<input id="email" name="email" type="email" value="{{ old('email', $joueur?->email) }}">
@error('email') <p>{{ $message }}</p> @enderror

@if ($joueur === null)
    <label for="password">{{ __('interface.password') }}</label>
    <input id="password" name="password" type="password">
    @error('password') <p>{{ $message }}</p> @enderror
@endif

<label for="image">{{ __('interface.image') }}</label>
<input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="image-help">
<p id="image-help">{{ __('interface.image_help') }}</p>
@error('image') <p>{{ $message }}</p> @enderror

@if ($joueur?->image_path)
    <img class="profile-image" src="{{ Storage::disk('public')->url($joueur->image_path) }}" alt="{{ __('interface.image_alt', ['username' => $joueur->username]) }}">
    <button type="submit" form="delete-image"><span aria-hidden="true">🗑</span> {{ __('interface.delete_image') }}</button>
@endif

<button type="submit">{{ __('interface.save') }}</button>
