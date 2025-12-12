<x-layouts.app>
<main>
    <h1>Créer un nouvel utilisateur</h1>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <label>Nom :</label>
        <input type="text" name="name" class="form-control" required>

        <label>Email :</label>
        <input type="email" name="email" class="form-control" required>

        <label>Mot de passe :</label>
        <input type="password" name="password" class="form-control" required>

        <label>Rôle :</label>
        <select name="role" class="form-control" required>
            <option value="user">Utilisateur</option>
            <option value="admin">Administrateur</option>
        </select>

        <button class="btn btn-primary mt-3">Créer</button>
    </form>
</main>
</x-layouts.app>
