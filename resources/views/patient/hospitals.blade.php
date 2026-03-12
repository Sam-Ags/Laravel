@extends('layouts.app')

@section('title', 'Hôpitaux')

@section('content')
<div class="card">
    <h2>Hôpitaux disponibles</h2>
    <ul>
        @forelse($hospitals as $hospital)
            <li>
                <strong>{{ $hospital->name }}</strong>
                @if($hospital->address) - {{ $hospital->address }} @endif
                <a href="{{ route('patient.doctors', $hospital) }}">Voir médecins</a>
            </li>
        @empty
            <li>Aucun hôpital.</li>
        @endforelse
    </ul>
</div>
@endsection
