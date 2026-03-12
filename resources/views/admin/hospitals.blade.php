@extends('layouts.app')

@section('title', 'Admin - Hôpitaux')

@section('content')
<div class="card">
    <h2>Ajouter un hôpital</h2>
    <form method="POST" action="{{ route('admin.hospitals.store') }}">
        @csrf
        <label>Nom</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Adresse</label>
        <input type="text" name="address" value="{{ old('address') }}">

        <label>Téléphone</label>
        <input type="text" name="phone" value="{{ old('phone') }}">

        <button type="submit">Ajouter</button>
    </form>
</div>

<div class="card">
    <h2>Liste des hôpitaux</h2>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Adresse</th>
                <th>Téléphone</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hospitals as $hospital)
                <tr>
                    <td>{{ $hospital->name }}</td>
                    <td>{{ $hospital->address }}</td>
                    <td>{{ $hospital->phone }}</td>
                    <td>
                        <form class="inline" method="POST" action="{{ route('admin.hospitals.delete', $hospital) }}">
                            @csrf
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun hôpital.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
