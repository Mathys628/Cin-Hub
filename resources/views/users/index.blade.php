<x-layouts.app>

<main>

    <h1>Gestion des utilisateurs</h1>

    <a href="{{ route('users.create') }}" class="btn btn-success mb-3">Créer un utilisateur</a>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>

        @foreach ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Modifier</a>

                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Supprimer cet utilisateur ?');">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach

        </tbody>
    </table>
</main>
</x-layouts.app>
