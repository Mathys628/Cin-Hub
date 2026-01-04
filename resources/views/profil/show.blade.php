{{-- resources/views/profil/show.blade.php --}}
<x-layouts.app>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">

            {{-- En-tête --}}
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div
                            class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                            <p class="text-gray-600">{{ $user->email }}</p>
                            @if($user->email_verified_at)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                ✓ Email vérifié
                            </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                ⚠ Email non vérifié
                            </span>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('profil.edit') }}"
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fa-solid fa-user-pen"></i>️  Modifier le profil
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Informations personnelles --}}
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations personnelles</h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom complet</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Adresse email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->email }}</p>
                        </div>


                        <div>
                            <label class="block text-sm font-medium text-gray-700">Rôle</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->role }}</p>
                        </div>


                        <div>
                            <label class="block text-sm font-medium text-gray-700">Membre depuis</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Actions du compte --}}
            <div class="mt-6 bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Actions du compte</h2>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('profil.edit') }}"
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fa-solid fa-user-pen"></i>️ Modifier le profil
                    </a>

                    <a href="{{ route('profil.edit') }}#password"
                       class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fa-solid fa-key"></i> Changer le mot de passe
                    </a>

                </div>
            </div>
            <h2 class="text-xl font-bold mt-8">Mes commentaires</h2>

            @forelse($commentaires as $commentaire)
                <div class="bg-gray-800 text-white p-4 rounded mt-4">
                    <p class="font-semibold">
                        Film :
                        <a href="{{ route('films.show', $commentaire->film_id) }}" class="underline">
                            {{ $commentaire->film->titre }}
                        </a>
                    </p>

                    <p>{{ $commentaire->contenu }}</p>
                    <p>Note : {{ $commentaire->note ?? '—' }}/5</p>

                    <p class="mt-1">
                        Statut :
                        <span class="
            {{ $commentaire->statut === 'valide' ? 'text-green-400' : '' }}
            {{ $commentaire->statut === 'en_attente' ? 'text-yellow-400' : '' }}
            {{ $commentaire->statut === 'refuse' ? 'text-red-400' : '' }}
        ">
            {{ $commentaire->statut }}
        </span>
                    </p>

                    {{-- MODIFIER / SUPPRIMER si en attente --}}
                    @if($commentaire->statut === 'en_attente')
                        <form method="POST" action="{{ route('commentaires.update', $commentaire) }}" class="mt-3">
                            @csrf
                            @method('PATCH')
                            <textarea name="contenu" class="w-full text-black">{{ $commentaire->contenu }}</textarea>
                            <input type="number" name="note" min="0" max="5"
                                   value="{{ $commentaire->note }}"
                                   class="mt-1 text-black">
                            <button class="bg-blue-500 px-3 py-1 mt-2 rounded">Modifier</button>
                        </form>

                        <form method="POST" action="{{ route('commentaires.delete', $commentaire) }}" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-400">Supprimer</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="mt-4">Aucun commentaire.</p>
            @endforelse


            {{-- Zone dangereuse --}}
            <div class="mt-6 bg-red-50 border border-red-200 rounded-lg p-6">
                <h2 class="text-lg font-semibold text-red-900 mb-4">⚠️ Zone dangereuse</h2>

                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-medium text-red-900">Supprimer le compte</h3>
                        <p class="text-sm text-red-700">
                            Cette action est irréversible. Toutes vos données seront définitivement supprimées.
                        </p>
                    </div>

                    <button onclick="confirmAccountDeletion()"
                            class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                        Supprimer le compte
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de confirmation de suppression --}}
    <div id="deleteAccountModal"
         class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>

                <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">
                    Confirmer la suppression
                </h3>

                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible et toutes vos
                        données seront perdues.
                    </p>

                    <form id="deleteAccountForm" method="POST" action="{{ route('profil.destroy') }}" class="mt-4">
                        @csrf
                        @method('DELETE')

                        <div class="mb-4">
                            <label for="confirmPassword" class="block text-sm font-medium text-gray-700">
                                Confirmez votre mot de passe :
                            </label>
                            <input type="password"
                                   id="confirmPassword"
                                   name="password"
                                   required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                        </div>

                        <div class="items-center px-4 py-3">
                            <button type="submit"
                                    class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
                                Oui, supprimer mon compte
                            </button>

                            <button type="button"
                                    onclick="closeDeleteModal()"
                                    class="mt-3 px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmAccountDeletion() {
            document.getElementById('deleteAccountModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteAccountModal').classList.add('hidden');
            document.getElementById('confirmPassword').value = '';
        }

        // Fermer le modal si on clique à l'extérieur
        document.getElementById('deleteAccountModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>

</x-layouts.app>
