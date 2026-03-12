@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="card">
    <h1>Système de gestion des rendez-vous médicaux</h1>
    <p>Plateforme pour patients, médecins et administrateurs.</p>
    <div class="grid">
        <div class="card">
            <h3>Patient</h3>
            <p>Créer un compte, choisir un hôpital et un médecin, prendre un rendez-vous.</p>
            <a href="{{ route('register') }}">S'inscrire</a>
        </div>
        <div class="card">
            <h3>Médecin</h3>
            <p>Consulter ses rendez-vous et gérer ses disponibilités.</p>
            <a href="{{ route('login') }}">Se connecter</a>
        </div>
        <div class="card">
            <h3>Administrateur</h3>
            <p>Gérer hôpitaux, médecins et utilisateurs.</p>
            <a href="{{ route('login') }}">Se connecter</a>
        </div>
    </div>
</div>
@endsection
