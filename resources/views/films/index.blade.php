<x-layouts.app>

    <main>
        <div class="flex-1 bg-white text-gray-900">
            <div class="container mx-auto px-6 py-8 flex-1">

                {{-- Messages de succès / erreur --}}
                @if(session('success'))
                    <div class="bg-green-600 text-white p-3 rounded-lg mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-600 text-white p-3 rounded-lg mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-700 text-white p-3 rounded-lg mb-6">
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Filtre par type --}}
                <form action="{{ route('films.index') }}" method="GET" class="mb-6 flex items-center gap-4">
                    <label for="type" class="text-lg">Filtrer par type :</label>
                    <select name="type" id="type" class="border rounded px-2 py-1 bg-gray-800 text-white">
                        <option value="All" @if($type == 'All') selected @endif>Tous</option>
                        <option value="long-métrage" @if($type == 'long-métrage') selected @endif>Long-métrage</option>
                        <option value="court-métrage" @if($type == 'court-métrage') selected @endif>Court-métrage</option>
                    </select>
                    <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-1 rounded">Filtrer</button>
                </form>

                {{-- En-tête --}}
                <div class="mb-6 flex items-center">
                    <h1 class="text-3xl font-bold">Liste des films</h1>

                    {{-- Bouton Ajouter → visible uniquement pour gestionnaire/admin --}}
                    @auth
                        @if(in_array(auth()->user()->role, ['gestionnaire', 'admin']))
                            <a href="{{ route('films.create') }}"
                               class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm ml-4">
                                Ajouter un film
                            </a>
                        @endif
                    @endauth
                </div>

                {{-- Liste des films --}}
                @if($films->isNotEmpty())
                    <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($films as $film)
                            {{-- On peut aussi gérer les boutons Modifier/Supprimer dans le composant <x-film> --}}
                            <x-film :film="$film"/>
                        @endforeach
                    </ul>
                @else
                    <h3 class="text-xl text-gray-400">Aucun film trouvé</h3>
                @endif
            </div>
        </div>
    </main>
</x-layouts.app>
