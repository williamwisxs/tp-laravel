@extends('layouts.app')

@section('content')
    <div class="actions">
        <a href="{{ route('user.index') }}">Liste</a>
        @if ($currentUser->isAdmin())
            <a href="{{ route('user.create') }}">Ajouter un utilisateur</a>
        @endif
    </div>


    <h2>Liste des utilisateurs</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td class="actions">
                        <a href="{{ route('user.show', $user->id) }}">Voir</a>

                        @if ($currentUser->isAdmin() || $currentUser->id === $user->id)
                            <a href="{{ route('user.edit', $user->id) }}">Modifier</a>
                        @endif

                        @if ($currentUser->isAdmin())
                            <form class="inline" method="POST" action="{{ route('user.role.update', $user->id) }}">
                                @csrf
                                <select name="role">
                                    <option value="admin" @selected($user->role === 'admin')>admin</option>
                                    <option value="collaborateur" @selected($user->role === 'collaborateur')>collaborateur</option>
                                </select>
                                <button type="submit">Modifier role</button>
                            </form>

                            <form class="inline" method="POST" action="{{ route('user.destroy', $user->id) }}" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                @csrf
                                <button type="submit">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

