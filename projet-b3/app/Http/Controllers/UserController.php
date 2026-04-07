<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $currentUser = $request->user();

        if (! $currentUser instanceof User) {
            abort(401);
        }

        $users = User::orderBy('id')->get();

        return view('users.index', [
            'users' => $users,
            'currentUser' => $currentUser,
        ]);
    }

    public function create(Request $request): View
    {
        $currentUser = $request->user();

        if (! $currentUser instanceof User) {
            abort(401);
        }

        $this->ensureAdmin($currentUser);

        return view('users.create', [
            'currentUser' => $currentUser,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $currentUser = $request->user();

        if (! $currentUser instanceof User) {
            abort(401);
        }

        $this->ensureAdmin($currentUser);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,collaborateur'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('user.index')->with('success', 'Utilisateur ajoute avec succes.');
    }

    public function show(Request $request, int $id): View
    {
        $currentUser = $request->user();

        if (! $currentUser instanceof User) {
            abort(401);
        }

        $user = User::findOrFail($id);

        return view('users.show', [
            'user' => $user,
            'currentUser' => $currentUser,
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        $currentUser = $request->user();

        if (! $currentUser instanceof User) {
            abort(401);
        }

        $user = User::findOrFail($id);

        if (! $this->canEditUser($currentUser, $user)) {
            abort(403, 'Action reservee au proprietaire du compte ou a un administrateur.');
        }

        return view('users.edit', [
            'user' => $user,
            'currentUser' => $currentUser,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $currentUser = $request->user();

        if (! $currentUser instanceof User) {
            abort(401);
        }

        $user = User::findOrFail($id);

        if (! $this->canEditUser($currentUser, $user)) {
            abort(403, 'Action reservee au proprietaire du compte ou a un administrateur.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc,dns', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['nullable', 'in:admin,collaborateur'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($currentUser->isAdmin() && isset($validated['role'])) {
            $user->role = $validated['role'];
        }

        $user->save();

        return redirect()->route('user.show', $user->id)->with('success', 'Informations utilisateur mises a jour avec succes.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $currentUser = $request->user();

        if (! $currentUser instanceof User) {
            abort(401);
        }

        $this->ensureAdmin($currentUser);

        $user = User::findOrFail($id);

        if ($user->id === $currentUser->id) {
            return redirect()->route('user.index')->withErrors(['delete' => 'Vous ne pouvez pas vous supprimer vous-meme.']);
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'Utilisateur supprime avec succes.');
    }

    public function updateRole(Request $request, int $id): RedirectResponse
    {
        $currentUser = $request->user();

        if (! $currentUser instanceof User) {
            abort(401);
        }

        $this->ensureAdmin($currentUser);

        $validated = $request->validate([
            'role' => ['required', 'in:admin,collaborateur'],
        ]);

        $user = User::findOrFail($id);

        $user->role = $validated['role'];
        $user->save();

        return redirect()->route('user.index')->with('success', 'Role mis a jour avec succes.');
    }


    private function ensureAdmin(User $user): void
    {
        if (! $user->isAdmin()) {
            abort(403, 'Action reservee aux administrateurs.');
        }
    }

    private function canEditUser(User $currentUser, User $targetUser): bool
    {
        return $currentUser->isAdmin() || $currentUser->id === $targetUser->id;
    }
}

