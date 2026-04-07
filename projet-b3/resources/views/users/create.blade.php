@extends('layouts.app')

@section('content')
    <div class="actions">
        <a href="{{ route('user.index') }}">Retour liste</a>
    </div>

    <h2>Ajouter un utilisateur</h2>
    <form method="POST" action="{{ route('user.store') }}">
        @csrf

        <label for="name">Nom</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>

        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="collaborateur" @selected(old('role') === 'collaborateur')>collaborateur</option>
            <option value="admin" @selected(old('role') === 'admin')>admin</option>
        </select>

        <div style="margin-top: 12px;">
            <button type="submit">Enregistrer</button>
        </div>
    </form>
@endsection

