@extends('layouts.app')

@section('title', 'Admin')

@section('content')
<div class="grid">
    <div class="card">
        <h3>Hôpitaux</h3>
        <p>{{ $stats['hospitals'] }}</p>
        <a href="{{ route('admin.hospitals') }}">Gérer</a>
    </div>
    <div class="card">
        <h3>Médecins</h3>
        <p>{{ $stats['doctors'] }}</p>
        <a href="{{ route('admin.doctors') }}">Gérer</a>
    </div>
    <div class="card">
        <h3>Patients</h3>
        <p>{{ $stats['patients'] }}</p>
        <a href="{{ route('admin.users') }}">Voir utilisateurs</a>
    </div>
</div>
@endsection
