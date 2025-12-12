<x-layouts.app>
    <h1 class="text-2xl font-bold mb-6">Créer un nouvel utilisateur</h1>

    <form method="POST" action="{{ route('users.store') }}" class="bg-white p-6 rounded shadow-md max-w-lg mx-auto">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-1">Nom :</label>
            <input type="text" name="name" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Email :</label>
            <input type="email" name="email" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Mot de passe :</label>
            <input type="password" name="password" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Rôle :</label>
            <select name="role" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="user">Utilisateur</option>
                <option value="gestionnaire">Gestionnaire</option>
                <option value="admin">Administrateur</option>
            </select>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Créer</button>
        </div>
    </form>
</x-layouts.app>
