<x-layouts.app>
    <h1 class="text-2xl font-bold mb-6">Modifier l'utilisateur</h1>

    <form method="POST" action="{{ route('users.update', $user) }}" class="bg-white p-6 rounded shadow-md max-w-lg mx-auto">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold mb-1">Nom :</label>
            <input type="text" name="name" value="{{ $user->name }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Email :</label>
            <input type="email" name="email" value="{{ $user->email }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Rôle :</label>
            <select name="role" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Utilisateur</option>
                <option value="gestionnaire" {{ $user->role === 'gestionnaire' ? 'selected' : '' }}>Gestionnaire</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrateur</option>
            </select>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('users.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Annuler</a>
            <button type="submit" class="bg-yellow-400 text-white px-4 py-2 rounded hover:bg-yellow-500">Modifier</button>
        </div>
    </form>
</x-layouts.app>
