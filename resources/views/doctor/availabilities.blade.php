@extends('layouts.app')

@section('title', 'Disponibilités')

@section('content')
<div class="card">
    <h2>Ajouter une disponibilité</h2>
    <form method="POST" action="{{ route('doctor.availabilities.store') }}">
        @csrf
        <label>Date</label>
        <input type="date" name="date" value="{{ old('date') }}" required>
        @error('date') <div class="error">{{ $message }}</div> @enderror

        <label>Heure de début</label>
        <input type="time" name="start_time" value="{{ old('start_time') }}" required>
        @error('start_time') <div class="error">{{ $message }}</div> @enderror

        <label>Heure de fin</label>
        <input type="time" name="end_time" value="{{ old('end_time') }}" required>
        @error('end_time') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Ajouter</button>
    </form>
</div>

<div class="card">
    <h2>Mes disponibilités</h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($availabilities as $av)
                <tr>
                    <td>{{ $av->date }}</td>
                    <td>{{ $av->start_time }}</td>
                    <td>{{ $av->end_time }}</td>
                    <td>
                        <form class="inline" method="POST" action="{{ route('doctor.availabilities.delete', $av) }}">
                            @csrf
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Aucune disponibilité.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
