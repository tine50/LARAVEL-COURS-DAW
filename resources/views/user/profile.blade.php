@extends('layouts.app')

@section('title', 'Page profil')

@section('content')
    Les informations de l'utilisateur N° {{ $user['id'] }} :

    <p>Nom : {{ $user['name'] }}</p>
    <p>Email : {{ $user['email'] }}</p>

@endsection
