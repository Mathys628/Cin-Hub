{{-- resources/views/profile/edit.blade.php --}}
<x-layouts.app>
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">

            {{-- En-tête --}}
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Modifier mon profil</h1>
                <p class="text-gray-600 mt-2">Gérez vos informations personnelles et vos paramètres de sécurité.</p>

                <div class="mt-4">
                    <a href="{{ route('profil.show') }}"
                       class="text-blue-600 hover:text-blue-500 font-medium">
                        ← Retour au profil
                    </a>
                </div>
            </div>

            <div class="space-y-6">

                {{-- Formulaire des informations personnelles --}}
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations personnelles</h2>

                    <form method="POST" action="{{ route('profil.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 gap-6">
                            {{-- Nom --}}
                            <div>
                                <x-label for="name"  required="true" class="dark:text-white" :value="__('Nom complet')"/>
                                <x-input type="text"
                                         name="name"
                                         id="name"
                                         :value="old('name', $user->name)"
                                         class="block w-full"/>
                                <p class="mt-1 text-sm text-gray-500">Votre nom complet tel qu'il apparaîtra sur votre profil.</p>
                            </div>

                            {{-- Email --}}
                            <div>
                                <x-label class="mb-3 dark:text-white" for="email" required="true" :value="__('Adresse mail')"/>
                                <x-input id="email"
                                         class="block w-full"
                                         type="email" name="email" :value="old('email', $user->email)" required autocomplete="new-nom-utilisateur"/>
                                @if($user->email_verified_at && old('email', $user->email) !== $user->getOriginal('email'))
                                    <p class="mt-1 text-sm text-amber-600">
                                        ⚠️ Si vous changez votre email, vous login sera modifié.
                                    </p>
                                @endif
                            </div>

                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                <i class="fa-solid fa-floppy-disk"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Formulaire de changement de mot de passe --}}
                <div id="password" class="bg-white shadow-md rounded-lg p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Changer le mot de passe</h2>

                    <form method="POST" action="{{ route('profil.password.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 gap-6">
                            {{-- Mot de passe actuel --}}
                            <div>
                                <x-label class="mb-3 dark:text-black" for="current_password" required="true" :value="__('Mot de passe actuel')"/>
                                <x-input id="current_password"
                                         class="block w-full"
                                         type="password"
                                         name="current_password"
                                         required />

                            </div>

                            {{-- Nouveau mot de passe --}}
                            <div>
                                <x-label class="mb-3 dark:text-black" for="current_password" required="true" :value="__('Nouveau mot de passe')"/>
                                <x-input id="password"
                                         class="block w-full"
                                         type="password"
                                         name="password"
                                         minlength="8"
                                         required />


                                {{-- Indicateur de force du mot de passe --}}
                                <div class="mt-2">
                                    <div class="flex items-center space-x-2 text-sm">
                                        <span class="text-gray-600">Force :</span>
                                        <div id="password-strength" class="flex space-x-1">
                                            <div class="w-6 h-2 bg-gray-200 rounded"></div>
                                            <div class="w-6 h-2 bg-gray-200 rounded"></div>
                                            <div class="w-6 h-2 bg-gray-200 rounded"></div>
                                            <div class="w-6 h-2 bg-gray-200 rounded"></div>
                                        </div>
                                        <span id="strength-text" class="text-gray-500">Très faible</span>
                                    </div>
                                </div>

                                <div class="mt-2 text-sm text-gray-500">
                                    <p><strong>Exigences :</strong></p>
                                    <ul class="list-disc list-inside mt-1 space-y-1">
                                        <li>Au moins 8 caractères</li>
                                        <li>Majuscules et minuscules</li>
                                        <li>Au moins un chiffre</li>
                                        <li>Au moins un caractère spécial</li>
                                    </ul>
                                </div>
                            </div>

                            {{-- Confirmation du nouveau mot de passe --}}
                            <div>
                                <div class="flex flex-wrap justify-between items-center gap-2 mb-3 ">
                                    <x-label class="dark:text-black"  required="true" for="password_confirmation" :value="__('Confirmer le Mot de passe')"/>
                                </div>

                                <x-input id="password_confirmation"
                                         class="block w-full"
                                         type="password"
                                         name="password_confirmation"
                                         required />
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit"
                                    class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                                <i class="fa-solid fa-key"></i> Changer le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Vérificateur de force du mot de passe
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const strength = calculatePasswordStrength(password);
            updateStrengthIndicator(strength);
        });

        function calculatePasswordStrength(password) {
            let score = 0;

            // Longueur
            if (password.length >= 8) score++;
            if (password.length >= 12) score++;

            // Caractères
            if (/[a-z]/.test(password)) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[\W_]/.test(password)) score++;

            // Bonus pour la diversité
            if (password.length >= 16) score++;

            return Math.min(score, 4);
        }

        function updateStrengthIndicator(strength) {
            const bars = document.querySelectorAll('#password-strength > div');
            const strengthText = document.getElementById('strength-text');

            const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500'];
            const texts = ['Très faible', 'Faible', 'Moyen', 'Fort'];

            bars.forEach((bar, index) => {
                // Réinitialiser les classes
                bar.className = 'w-6 h-2 rounded';

                if (index < strength) {
                    bar.classList.add(colors[strength - 1]);
                } else {
                    bar.classList.add('bg-gray-200');
                }
            });

            strengthText.textContent = strength > 0 ? texts[strength - 1] : 'Très faible';
            strengthText.className = strength > 2 ? 'text-green-600' : strength > 1 ? 'text-yellow-600' : 'text-red-600';
        }
    </script>
</x-layouts.app>
