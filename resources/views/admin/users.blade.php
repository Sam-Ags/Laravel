@extends('layouts.app')

@section('title', 'Admin - Utilisateurs')

@section('content')
<div class="card">
    <h2>Utilisateurs</h2>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Aucun utilisateur.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
