@extends('layouts.app')

@section('content')
<h1>{{ __('interface.account_title', ['username' => $user->username]) }}</h1>
<p>{{ __('interface.email') }} : {{ $user->email }}</p>
<p>ELO : {{ $user->elo }}</p>

<h2>{{ __('interface.elo_history') }}</h2>
@forelse ($historiques as $historique)
    <p>{{ $historique->created_at }} : {{ $historique->elo_before }} → {{ $historique->elo_after }}</p>
@empty
    <p>{{ __('interface.no_elo_history') }}</p>
@endforelse
@endsection
