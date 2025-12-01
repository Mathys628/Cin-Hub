<x-layouts.app>

    <div class="mx-auto max-w-xl mb-10">
        <div class="mt-10 bg-gray-800 border border-gray-700 rounded-xl shadow-lg">
            <div class="p-6 sm:p-8">

                <div class="text-center">
                    <h1 class="block text-3xl font-extrabold text-indigo-400 uppercase">
                        Inscription
                    </h1>
                    <p class="mt-2 text-sm text-white">
                        Déjà un compte ?
                        <a class="text-indigo-400 hover:underline font-medium"
                           href="{{ route('login') }}">
                            Connectez-vous ici
                        </a>
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="mt-6">
                    @csrf

                        <div>
                            <x-label for="prenom" class="mb-2 text-white">Prénom</x-label>
                            <x-input id="prenom" type="text" name="prenom" value="{{ old('prenom') }}" required autofocus />
                            @error('prenom')
                            <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <x-label for="nom" class="mb-2 text-white">Nom</x-label>
                            <x-input id="nom" type="text" name="nom" value="{{ old('nom') }}" required />
                            @error('nom')
                            <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <x-label for="email" class="mb-2 text-white" :value="__('Adresse mail')" />
                            <x-input id="email"
                                     class="block w-full bg-gray-900 border-gray-700 text-white"
                                     type="email" name="email" :value="old('email')" required />
                        </div>

                        <div>
                            <x-label for="password" class="mb-2 text-white" :value="__('Mot de passe')" />
                            <x-input id="password"
                                     class="block w-full bg-gray-900 border-gray-700 text-white"
                                     type="password" name="password" required autocomplete="new-password" />
                        </div>

                        <div>
                            <x-label for="password_confirmation" class="mb-2 text-white" :value="__('Confirmer le mot de passe')" />
                            <x-input id="password_confirmation"
                                     class="block w-full bg-gray-900 border-gray-700 text-white"
                                     type="password" name="password_confirmation" required />
                        </div>

                        <button type="submit"
                                class="w-full py-3 rounded-lg bg-indigo-500 text-white font-medium hover:bg-indigo-600 transition">
                            {{ __('Créer un compte') }}
                        </button>

                </form>

            </div>
        </div>
    </div>

</x-layouts.app>
