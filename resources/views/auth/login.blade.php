@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="card">
    <h2>Connexion</h2>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Mot de passe</label>
        <input type="password" name="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Se connecter</button>
    </form>
</div>
@endsection
