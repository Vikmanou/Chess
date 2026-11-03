@extends('layouts.app')

@section('title', __('interface.register'))

@section('content')
<h1>{{ __('interface.create_account') }}</h1>
<form method="post" action="{{ route('register.store') }}">
    @csrf
    <label for="username">{{ __('interface.username') }}</label>
    <input id="username" name="username" type="text" value="{{ old('username') }}" required>
    @error('username') <p>{{ $message }}</p> @enderror

    <label for="email">{{ __('interface.email_address') }}</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required>
    @error('email') <p>{{ $message }}</p> @enderror

    <label for="email_confirmation">{{ __('interface.email_confirmation') }}</label>
    <input id="email_confirmation" name="email_confirmation" type="email" value="{{ old('email_confirmation') }}" required>

    <label for="password">{{ __('interface.password') }}</label>
    <input id="password" name="password" type="password" required>
    @error('password') <p>{{ $message }}</p> @enderror

    <label for="password_confirmation">{{ __('interface.password_confirmation') }}</label>
    <input id="password_confirmation" name="password_confirmation" type="password" required>

    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
    @error('g-recaptcha-response') <p>{{ $message }}</p> @enderror

    <button type="submit">{{ __('interface.register_submit') }}</button>
</form>
@endsection

@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush
