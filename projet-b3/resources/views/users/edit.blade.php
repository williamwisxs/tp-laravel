@extends('layouts.app')

@section('content')
    <div class="actions">
        <a href="{{ route('user.index') }}">Retour liste</a>
        <a href="{{ route('user.show', $user->id) }}">Retour detail</a>
    </div>

    <h2>Modifier utilisateur #{{ $user->id }}</h2>

    <form method="POST" action="{{ route('user.update', $user->id) }}">
        @csrf

        <label for="name">Nom</label>
        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>

        <label for="password">Nouveau mot de passe (optionnel)</label>
        <input id="password" type="password" name="password">

        @if ($currentUser->isAdmin())
            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="admin" @selected(old('role', $user->role) === 'admin')>admin</option>
                <option value="collaborateur" @selected(old('role', $user->role) === 'collaborateur')>collaborateur</option>
            </select>
        @endif

        <div style="margin-top: 12px;">
            <button type="submit">Enregistrer les modifications</button>
        </div>
    </form>
@endsection

