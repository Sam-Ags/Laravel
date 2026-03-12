@extends('layouts.app')

@section('title', 'Espace Médecin')

@section('content')
<div class="card">
    <h2>Rendez-vous à venir</h2>
    <a href="{{ route('doctor.availabilities') }}">Gérer mes disponibilités</a>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Heure</th>
                <th>Patient</th>
                <th>Hôpital</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $appt)
                <tr>
                    <td>{{ $appt->date }}</td>
                    <td>{{ $appt->time }}</td>
                    <td>{{ $appt->patient->name ?? '-' }}</td>
                    <td>{{ $appt->hospital->name ?? '-' }}</td>
                    <td><span class="status">{{ $appt->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucun rendez-vous.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
