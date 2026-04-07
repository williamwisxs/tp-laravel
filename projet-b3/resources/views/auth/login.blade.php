@extends('layouts.app')

@section('content')
    <h2>Connexion</h2>

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>

        <div style="margin-top: 12px;">
            <button type="submit">Se connecter</button>
        </div>
    </form>
@endsection

