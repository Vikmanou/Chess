@extends('layouts.app')

@section('title', __('interface.administration'))

@section('content')
<h1>{{ __('interface.administration') }}</h1>
<h2>{{ __('interface.accounts') }}</h2>
@foreach ($comptes as $compte)
    <p>{{ $compte->username }} - ELO : {{ $compte->elo }} - {{ __('interface.role_'.$compte->role) }}</p>
@endforeach
@endsection
