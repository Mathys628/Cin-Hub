<x-layouts.app>
    <main class="container mx-auto px-6 py-8">
        <div class="max-w-4xl mx-auto bg-gray-800 text-white rounded-xl shadow-md overflow-hidden">
            <div class="w-full bg-gray-800 my-4 grid grid-cols-1 md:grid-cols-2 gap-4 p-4">
                @forelse($film->medias as $media)
                    <img src="{{ $media->url }}" alt="{{ $film->titre }}" class="w-full h-auto object-contain rounded">
                @empty
                    <img src="https://via.placeholder.com/400x600.png?text=Pas+d'image" alt="{{ $film->titre }}" class="w-full h-auto object-contain">
                @endforelse
            </div>

            <div class="p-6">
                <h1 class="text-3xl font-bold mb-4">{{ $film->titre ?? 'Titre inconnu' }}</h1>

                @if($film->date_sortie)
                    <p class="mb-2">Date de sortie : <span class="font-semibold">{{ \Carbon\Carbon::parse($film->date_sortie)->format('d/m/Y') }}</span></p>
                @endif

                @if($film->duree)
                    <p class="mb-2">Durée : <span class="font-semibold">{{ $film->duree }} minutes</span></p>
                @endif

                @if($film->note)
                    <p class="mb-2">Note moyenne : <span class="font-semibold">{{ $film->note }}/5</span></p>
                @endif

                @if($film->synopsis)
                    <p class="mt-4">{{ $film->synopsis }}</p>
                @endif

                <div class="mt-6 flex gap-4">
                    {{-- Modifier et Supprimer visibles uniquement pour gestionnaire et admin --}}
                    @auth
                        @if(in_array(auth()->user()->role, ['gestionnaire', 'admin']))
                            <a href="{{ route('films.edit', $film->id) }}" class="bg-yellow-500 hover:bg-yellow-600 px-4 py-2 rounded">Modifier</a>

                            <form action="{{ route('films.destroy', $film->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce film ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded">Supprimer</button>
                            </form>
                        @endif
                    @endauth

                    {{-- Retour à la liste visible pour tous --}}
                    <a href="{{ route('films.index') }}" class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded">Retour à la liste</a>
                </div>

                <p class="mt-4"><strong>Genres :</strong>
                    @foreach($film->genres as $genre)
                        <span class="inline-block bg-gray-200 text-gray-800 px-2 py-1 rounded mr-1">{{ $genre->nom }}</span>
                    @endforeach
                </p>

                <p><strong>Acteurs :</strong></p>
                <div class="mt-2 space-y-2">
                    @foreach($film->acteurs as $acteur)
                        <x-acteur-card :acteur="$acteur" :pivot="$acteur->pivot"/>
                    @endforeach
                </div>
                <h2 class="text-xl font-bold mt-8">Laisser un commentaire</h2>

                @auth
                    <form method="POST" action="{{ route('commentaires.store') }}" class="bg-gray-700 p-4 rounded space-y-3">
                        @csrf
                        <input type="hidden" name="film_id" value="{{ $film->id }}">

                        <textarea
                            name="contenu"
                            required
                            class="w-full p-2 rounded border border-gray-400 focus:border-blue-500 focus:ring focus:ring-blue-300 text-white"
                            placeholder="Votre commentaire...">
                        </textarea>

                        <div class="flex items-center gap-2">
                            <label for="note" class="text-white">Note :</label>
                            <input
                                type="number"
                                name="note"
                                min="0" max="5"
                                class="w-20 p-1 rounded border border-gray-400 focus:border-blue-500 focus:ring focus:ring-blue-300 text-black">
                            <button class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded">Envoyer</button>
                        </div>
                    </form>

                @else
                    <p class="mt-2 text-gray-300">Connectez-vous pour laisser un commentaire.</p>
                @endauth

                <h2 class="text-xl font-bold mt-8 mb-2">Commentaires</h2>
            @foreach($film->commentaires->where('statut','valide') as $commentaire)
                    <div class="bg-gray-700 p-3 rounded mt-3">
                        <p class="font-semibold">{{ $commentaire->user->name }}</p>
                        <p>{{ $commentaire->contenu }}</p>
                        <small>Note : {{ $commentaire->note }}/5</small>

                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <form method="POST" action="{{ route('commentaires.delete',$commentaire) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-400">Supprimer</button>
                            </form>
                        @endif
                    </div>
                @endforeach

                @auth
                    @if(auth()->user()->role === 'admin')
                        <h2 class="text-xl font-bold mt-8 mb-2">Commentaires en attente</h2>
                        @forelse($film->commentaires->where('statut','en_attente') as $commentaire)
                            <div class="bg-yellow-700 p-3 rounded mt-3 flex justify-between items-start">
                                <div>
                                    <p class="font-semibold">{{ $commentaire->user->name }}</p>
                                    <p>{{ $commentaire->contenu }}</p>
                                    <small>Note : {{ $commentaire->note }}/5</small>
                                </div>
                                <form method="POST" action="{{ route('commentaires.validate', $commentaire) }}">
                                    @csrf
                                    <button class="bg-green-500 hover:bg-green-600 px-3 py-1 rounded">Valider</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-gray-300 mt-2">Aucun commentaire en attente.</p>
                        @endforelse
                    @endif
                @endauth




            </div>
        </div>
    </main>
</x-layouts.app>
