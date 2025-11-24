<x-layouts.app>

    <div class="mx-auto max-w-xl mb-10">
        <div class="mt-10 bg-gray-800 border border-gray-700 rounded-xl shadow-lg">
            <div class="p-6 sm:p-8">

                <div class="text-center">
                    <h1 class="block text-3xl font-extrabold text-indigo-400 uppercase">
                        Inscription
                    </h1>
                    <p class="mt-2 text-sm text-gray-300">
                        Déjà un compte ?
                        <a class="text-indigo-400 hover:underline font-medium"
                           href="{{ route('login') }}">
                            Connectez-vous ici
                        </a>
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="mt-6">
                    @csrf

                    <div class="grid gap-y-5">

                        {{-- Nom --}}
                        <div>
                            <x-label for="name" class="mb-2 text-gray-300" :value="__('Nom')" />
                            <x-input id="name"
                                     class="block w-full bg-gray-900 border-gray-700 text-white"
                                     type="text" name="name" :value="old('name')" required autofocus />
                        </div>

                        {{-- Email --}}
                        <div>
                            <x-label for="email" class="mb-2 text-gray-300" :value="__('Adresse mail')" />
                            <x-input id="email"
                                     class="block w-full bg-gray-900 border-gray-700 text-white"
                                     type="email" name="email" :value="old('email')" required />
                        </div>

                        {{-- Mot de passe --}}
                        <div>
                            <x-label for="password" class="mb-2 text-gray-300" :value="__('Mot de passe')" />
                            <x-input id="password"
                                     class="block w-full bg-gray-900 border-gray-700 text-white"
                                     type="password" name="password" required autocomplete="new-password" />
                        </div>

                        {{-- Confirmation --}}
                        <div>
                            <x-label for="password_confirmation" class="mb-2 text-gray-300" :value="__('Confirmer le mot de passe')" />
                            <x-input id="password_confirmation"
                                     class="block w-full bg-gray-900 border-gray-700 text-white"
                                     type="password" name="password_confirmation" required />
                        </div>

                        {{-- Bouton --}}
                        <button type="submit"
                                class="w-full py-3 rounded-lg bg-indigo-500 text-white font-medium hover:bg-indigo-600 transition">
                            {{ __('Créer un compte') }}
                        </button>

                    </div>
                </form>

            </div>
        </div>
    </div>

</x-layouts.app>
