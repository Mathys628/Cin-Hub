<x-layouts.app>

    <div class="mx-auto max-w-xl mb-10">
        <div class="mt-10 bg-gray-800 border border-gray-700 rounded-xl shadow-lg">
            <div class="p-6 sm:p-8">

                <div class="text-center">
                    <h1 class="block text-3xl font-extrabold text-indigo-400 uppercase">
                        Connexion
                    </h1>
                    <p class="mt-2 text-sm text-gray-300">
                        Pas encore inscrit ?
                        <a class="text-indigo-400 hover:underline font-medium"
                           href="{{ route('register') }}">
                            Inscrivez-vous ici
                        </a>
                    </p>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}" class="mt-6">
                    @csrf

                    <div class="grid gap-y-5">

                        <!-- Email -->
                        <div>
                            <x-label for="email" class="mb-2 text-gray-300" :value="__('Adresse mail')" />
                            <x-input id="email"
                                     class="block w-full bg-gray-900 border-gray-700 text-white"
                                     type="email" name="email" :value="old('email')" required/>
                        </div>

                        <!-- Password -->
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <x-label for="password" class="text-gray-300" :value="__('Mot de passe')" />
                                <a class="text-sm text-indigo-400 hover:underline"
                                   href="{{ route('password.request') }}">
                                    Mot de passe oublié ?
                                </a>
                            </div>

                            <x-input id="password"
                                     class="block w-full bg-gray-900 border-gray-700 text-white"
                                     type="password" name="password" required/>
                        </div>

                        <!-- Remember me -->
                        <div class="flex items-center">
                            <x-input id="remember-me"
                                     type="checkbox"
                                     name="remember"
                                     class="bg-gray-900 border-gray-700 text-indigo-500" />
                            <label for="remember-me" class="ml-2 text-gray-300">Rester connecté</label>
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                                class="w-full py-3 rounded-lg bg-indigo-500 text-white font-medium hover:bg-indigo-600 transition">
                            Se connecter
                        </button>

                    </div>
                </form>
                <!-- End Form -->

            </div>
        </div>
    </div>

</x-layouts.app>
