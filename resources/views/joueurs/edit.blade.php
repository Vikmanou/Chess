@extends('layouts.app')

@section('title', __('interface.edit_profile'))

@section('content')
<h1>{{ __('interface.edit_profile') }}</h1>
<form method="post" action="{{ route('joueurs.update', $joueur) }}" enctype="multipart/form-data">
    @method('PATCH')
    @include('joueurs._form')
</form>
@if ($joueur->image_path)
    <form id="delete-image" method="post" action="{{ route('joueurs.image.destroy', $joueur) }}">
        @csrf
        @method('DELETE')
    </form>
@endif
@endsection
