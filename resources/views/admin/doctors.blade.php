@extends('layouts.app')

@section('title', 'Admin - Médecins')

@section('content')
<div class="card">
    <h2>Ajouter un médecin</h2>
    <form method="POST" action="{{ route('admin.doctors.store') }}">
        @csrf
        <label>Nom</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Téléphone</label>
        <input type="text" name="phone" value="{{ old('phone') }}">

        <label>Mot de passe</label>
        <input type="password" name="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Hôpital</label>
        <select name="hospital_id" required>
            <option value="">-- choisir --</option>
            @foreach($hospitals as $hospital)
                <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
            @endforeach
        </select>
        @error('hospital_id') <div class="error">{{ $message }}</div> @enderror

        <label>Spécialité</label>
        <input type="text" name="specialty" value="{{ old('specialty') }}">

        <button type="submit">Ajouter</button>
    </form>
</div>

<div class="card">
    <h2>Liste des médecins</h2>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Hôpital</th>
                <th>Spécialité</th>
            </tr>
        </thead>
        <tbody>
            @forelse($doctors as $profile)
                <tr>
                    <td>{{ $profile->user->name ?? '-' }}</td>
                    <td>{{ $profile->user->email ?? '-' }}</td>
                    <td>{{ $profile->hospital->name ?? '-' }}</td>
                    <td>{{ $profile->specialty }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun médecin.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
