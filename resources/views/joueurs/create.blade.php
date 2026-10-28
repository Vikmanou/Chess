@extends('layouts.app')

@section('title', __('interface.create_account'))

@section('content')
<h1>{{ __('interface.create_account') }}</h1>
<form method="post" action="{{ route('joueurs.store') }}" enctype="multipart/form-data">
    @include('joueurs._form', ['joueur' => null])
</form>
@endsection
