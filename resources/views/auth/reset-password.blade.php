<x-layouts.app>
    <main class="container mx-auto px-6 py-8 max-w-md">
        <div class="bg-gray-800 text-white rounded-xl shadow-md p-6">
            <h1 class="text-2xl font-bold mb-6">Nouveau mot de passe</h1>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-4">
                    <label for="email" class="block mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $request->email) }}" required
                           class="w-full px-3 py-2 rounded text-gray-900">
                    @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block mb-1">Mot de passe</label>
                    <input type="password" name="password" id="password" required
                           class="w-full px-3 py-2 rounded text-gray-900">
                    @error('password')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="block mb-1">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                           class="w-full px-3 py-2 rounded text-gray-900">
                </div>

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 py-2 rounded font-semibold">
                    Réinitialiser le mot de passe
                </button>
            </form>

            <p class="mt-4 text-sm">
                <a href="{{ route('login') }}" class="text-blue-400 hover:underline">Retour à la connexion</a>
            </p>
        </div>
    </main>
</x-layouts.app>
