@extends('layouts.app')

@section('title', 'Espace Patient')

@section('content')
<div class="card">
    <h2>Mes rendez-vous</h2>
    <a href="{{ route('patient.appointments.create') }}">Prendre un rendez-vous</a>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Heure</th>
                <th>Médecin</th>
                <th>Hôpital</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $appt)
                <tr>
                    <td>{{ $appt->date }}</td>
                    <td>{{ $appt->time }}</td>
                    <td>{{ $appt->doctor->name ?? '-' }}</td>
                    <td>{{ $appt->hospital->name ?? '-' }}</td>
                    <td><span class="status">{{ $appt->status }}</span></td>
                    <td>
                        @if($appt->status !== 'cancelled')
                            <form class="inline" method="POST" action="{{ route('patient.appointments.cancel', $appt) }}">
                                @csrf
                                <button type="submit">Annuler</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Aucun rendez-vous.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
