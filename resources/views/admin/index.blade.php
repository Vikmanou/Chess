@extends('layouts.app')

@section('content')
<h1>{{ __('interface.administration') }}</h1>
@foreach ($comptes as $compte)
    <p>{{ $compte->username }} - {{ __('interface.role_'.$compte->role) }}</p>
@endforeach
@endsection
