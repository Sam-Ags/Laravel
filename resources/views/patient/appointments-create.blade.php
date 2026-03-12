@extends('layouts.app')

@section('title', 'Prendre un rendez-vous')

@section('content')
<div class="card">
    <h2>Prendre un rendez-vous</h2>
    <form method="POST" action="{{ route('patient.appointments.store') }}">
        @csrf
        <label>Hôpital</label>
        <select name="hospital_id" required>
            <option value="">-- choisir --</option>
            @foreach($hospitals as $hospital)
                <option value="{{ $hospital->id }}" @selected(old('hospital_id') == $hospital->id)>{{ $hospital->name }}</option>
            @endforeach
        </select>
        @error('hospital_id') <div class="error">{{ $message }}</div> @enderror

        <label>Médecin</label>
        <select name="doctor_id" required>
            <option value="">-- choisir --</option>
            @foreach($doctors as $profile)
                <option value="{{ $profile->user_id }}" @selected(old('doctor_id') == $profile->user_id)>
                    {{ $profile->user->name ?? 'Médecin' }} ({{ $profile->hospital->name ?? 'Hôpital' }})
                </option>
            @endforeach
        </select>
        @error('doctor_id') <div class="error">{{ $message }}</div> @enderror

        <label>Date</label>
        <input type="date" name="date" value="{{ old('date') }}" required>
        @error('date') <div class="error">{{ $message }}</div> @enderror

        <label>Heure</label>
        <input type="time" name="time" value="{{ old('time') }}" required>
        @error('time') <div class="error">{{ $message }}</div> @enderror

        <label>Notes</label>
        <textarea name="notes" rows="3">{{ old('notes') }}</textarea>

        <button type="submit">Valider</button>
    </form>
</div>
@endsection
