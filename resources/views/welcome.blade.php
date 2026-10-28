@extends('layouts.app')

@section('content')
    <h1>{{ __('interface.app_name') }}</h1>
    <p><a href="{{ route('joueurs.index') }}">{{ __('interface.leaderboard') }}</a></p>
@endsection
