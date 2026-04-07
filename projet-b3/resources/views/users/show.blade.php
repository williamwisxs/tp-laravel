@extends('layouts.app')

@section('content')
    <div class="actions">
        <a href="{{ route('user.index') }}">Retour liste</a>
        @if ($currentUser->isAdmin() || $currentUser->id === $user->id)
            <a href="{{ route('user.edit', $user->id) }}">Modifier</a>
        @endif
    </div>

    <h2>Detail utilisateur #{{ $user->id }}</h2>

    <p><strong>Nom :</strong> {{ $user->name }}</p>
    <p><strong>Email :</strong> {{ $user->email }}</p>
    <p><strong>Role :</strong> {{ $user->role }}</p>
@endsection

