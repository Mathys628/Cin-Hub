<x-layouts.app>
<main>
    <h1>Modifier un utilisateur</h1>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')

        <label>Nom :</label>
        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>

        <label>Email :</label>
        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>

        <label>Rôle :</label>
        <select name="role" class="form-control">
            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Utilisateur</option>
            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrateur</option>
        </select>

        <button class="btn btn-warning mt-3">Modifier</button>
    </form>
    </main>
    </x-layouts.app>
