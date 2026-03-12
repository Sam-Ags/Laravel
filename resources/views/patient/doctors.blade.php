@extends('layouts.app')

@section('title', 'Médecins')

@section('content')
<div class="card">
    <h2>Médecins - {{ $hospital->name }}</h2>
    <ul>
        @forelse($doctors as $profile)
            <li>
                <strong>{{ $profile->user->name ?? '-' }}</strong>
                @if($profile->specialty) - {{ $profile->specialty }} @endif
            </li>
        @empty
            <li>Aucun médecin.</li>
        @endforelse
    </ul>
</div>
@endsection
