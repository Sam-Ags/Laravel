@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="card">
    <h2>Inscription patient</h2>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label>Nom complet</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Téléphone</label>
        <input type="text" name="phone" value="{{ old('phone') }}">
        @error('phone') <div class="error">{{ $message }}</div> @enderror

        <label>Mot de passe</label>
        <input type="password" name="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Créer un compte</button>
    </form>
</div>
@endsection
