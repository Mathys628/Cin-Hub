<x-layouts.app>
    <main class="container mx-auto px-6 py-8 max-w-md">
        <div class="bg-gray-800 text-white rounded-xl shadow-md p-6">
            <h1 class="text-2xl font-bold mb-6">Réinitialiser le mot de passe</h1>

            @if(session('status'))s
                <div class="bg-green-500 text-white p-2 mb-4 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="block mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           class="w-full px-3 py-2 rounded text-gray-900">
                    @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-2 rounded font-semibold">
                    Envoyer le lien de réinitialisation
                </button>
            </form>

            <p class="mt-4 text-sm">
                <a href="{{ route('login') }}" class="text-blue-400 hover:underline">Retour à la connexion</a>
            </p>
        </div>
    </main>
</x-layouts.app>
