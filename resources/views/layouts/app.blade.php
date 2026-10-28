<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('interface.app_name'))</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('scripts')
</head>
<body>
    <header>
        <nav aria-label="{{ __('interface.navigation') }}">
            <a href="{{ url('/') }}">{{ __('interface.app_name') }}</a>
            <a href="{{ route('joueurs.index') }}">{{ __('interface.players') }}</a>
            <a href="{{ route('joueurs.create') }}">{{ __('interface.create_account') }}</a>
            <a href="{{ url('/recits') }}">{{ __('interface.stories') }}</a>
        </nav>
        <form class="locale-form" method="post" action="{{ route('locale.update') }}">
            @csrf
            <label for="locale">{{ __('interface.language') }}</label>
            <select id="locale" name="locale">
                <option value="fr" @selected(app()->getLocale() === 'fr')>Français</option>
                <option value="en" @selected(app()->getLocale() === 'en')>English</option>
            </select>
            <button type="submit">{{ __('interface.apply') }}</button>
        </form>
    </header>
    <main>
        @if (session('status')) <p class="status" role="status">{{ session('status') }}</p> @endif
        @yield('content')
    </main>
</body>
</html>
