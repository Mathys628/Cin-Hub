<x-layouts.app>
    <main class="container mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold mb-6">Modifier le film</h1>


        <form action="{{ route('films.update', $film->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') {{-- Indique que c'est une requête PUT pour la mise à jour --}}

            <div class="mb-4">
                <label for="titre" class="block text-black mb-2">Titre</label>
                <input type="text" name="titre" id="titre" value="{{ old('titre', $film->titre) }}" class="w-full p-2 rounded bg-gray-700 text-white" >
            </div>

            <!-- Médias existants -->
            <div class="mb-4">
                <label class="block text-black mb-2">Médias existants :</label>
                <div class="grid grid-cols-3 gap-4">
                    @foreach($film->medias as $media)
                        <div class="bg-gray-800 p-2 rounded">
                            @if(str_contains($media->type, 'image'))
                                <img src="{{ $media->url }}" class="w-full h-32 object-cover rounded">
                            @elseif(str_contains($media->type, 'video'))
                                <video controls class="w-full h-32 rounded">
                                    <source src="{{ $media->url }}" type="{{ $media->type }}">
                                </video>
                            @else
                                <a href="{{ $media->url }}" target="_blank">{{ $media->description }}</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Ajouter de nouveaux médias -->
            <div class="mb-4">
                <label class="block text-black mb-2">Ajouter de nouveaux médias (URL) :</label>
                <input type="text" name="medias[]" class="w-full p-2 rounded bg-gray-700 text-white mb-2" placeholder="https://exemple.com/nouveau1.jpg">
                <input type="text" name="medias[]" class="w-full p-2 rounded bg-gray-700 text-white mb-2" placeholder="https://exemple.com/nouveau2.png">
            </div>

            <div class="mb-4">
                <label class="block text-black mb-2">Ou télécharger des fichiers</label>
                <input type="file" name="media_files[]" multiple class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label for="synopsis" class="block text-black mb-2">Synopsis :</label>
                <textarea name="synopsis" id="synopsis" class="w-full p-2 rounded bg-gray-700 text-white">{{ old('synopsis', $film->synopsis) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="date_sortie" class="block text-black mb-2">Date de sortie :</label>
                <input type="date" name="date_sortie" id="date_sortie" value="{{ old('date_sortie', $film->date_sortie) }}" class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label for="duree" class="block text-black mb-2">Durée (minutes) :</label>
                <input type="number" name="duree" id="duree" value="{{ old('duree', $film->duree) }}" class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label for="note" class="block text-black mb-2">Note moyenne :</label>
                <input type="number" name="note" id="note" step="0.1"  value="{{ old('note', $film->note) }}" class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label class="block text-black mb-2">Genres :</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($genres as $genre)
                        <label class="inline-flex items-center bg-gray-700 text-white px-3 py-1 rounded cursor-pointer">
                            <input type="checkbox" name="genres[]" value="{{ $genre->id }}"
                                   class="mr-2"
                                   @if(isset($film) && $film->genres->contains($genre->id)) checked @endif>
                            {{ $genre->nom }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Acteurs existants --}}
            <h2 class="text-xl font-bold mb-2">Acteurs du film :</h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-4">
                @foreach($film->acteurs as $acteur)
                    <div class="border border-gray-500 rounded p-3 bg-gray-800">
                        <p class="font-semibold text-white mb-2">{{ $acteur->nom }} {{ $acteur->prenom }}</p>

                        <label class="block mb-1 text-white font-semibold">Rôle</label>
                        <input type="text" name="roles_existing[{{ $acteur->id }}]" value="{{ $acteur->pivot->role }}" class="w-full p-1 rounded bg-gray-700 text-white mb-2">

                        <label class="block mb-1 text-white font-semibold">Note</label>
                        <input type="number" name="notes_existing[{{ $acteur->id }}]" value="{{ $acteur->pivot->note }}" step="0.1" min="0" max="5" class="w-full p-1 rounded bg-gray-700 text-white mb-2">

                        <label class="inline-flex items-center text-white font-semibold mb-2">
                            <input type="checkbox" name="delete_acteurs[]" value="{{ $acteur->id }}" class="mr-2">
                            Supprimer
                        </label>
                    </div>
                @endforeach
            </div>

            {{-- Ajouter de nouveaux acteurs --}}
            <h2 class="text-xl font-bold mb-2">Ajouter un nouvel acteur :</h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-4">
                @for($i = 0; $i < 4; $i++)
                    <div class="border border-gray-500 rounded p-3 bg-gray-800">
                        <label class="block mb-1 text-white font-semibold">Acteur {{ $i+1 }}</label>
                        <select name="acteurs_new[{{ $i }}]" class="w-full p-1 rounded bg-gray-700 text-white">
                            <option value="">-- Aucun --</option>
                            @foreach($acteurs as $acteur)
                                <option value="{{ $acteur->id }}">{{ $acteur->nom }} {{ $acteur->prenom }}</option>
                            @endforeach
                        </select>

                        <label class="block mt-2 mb-1 text-white font-semibold">Rôle</label>
                        <input type="text" name="roles_new[{{ $i }}]" class="w-full p-1 rounded bg-gray-700 text-white">

                        <label class="block mt-2 mb-1 text-white font-semibold">Note</label>
                        <input type="number" name="notes_new[{{ $i }}]" step="0.1" min="0" max="5" class="w-full p-1 rounded bg-gray-700 text-white">
                    </div>
                @endfor
            </div>



            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded">Mettre à jour</button>
        </form>
        {{-- Upload de média --}}
        <div class="mt-8 bg-gray-900 p-6 rounded-lg">
            <h2 class="text-xl font-semibold mb-4 text-white">Ajouter un média</h2>

            @if(session('success'))
                <div class="mb-4 text-green-500">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('medias.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="film_id" value="{{ $film->id }}">

                <div class="mb-4">
                    <label class="block text-white mb-2">Fichier</label>
                    <input type="file" name="file" required
                           class="w-full text-white bg-gray-800 p-2 rounded">
                </div>

                <div class="mb-4">
                    <label class="block text-white mb-2">Description</label>
                    <textarea name="description"
                              class="w-full bg-gray-800 text-white p-2 rounded"></textarea>
                </div>

                <button type="submit"
                        class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded">
                    Ajouter le média
                </button>
            </form>
        </div>
        @if($film->medias->count())
            <div class="mt-6">
                <h3 class="text-lg text-white mb-3">Médias existants</h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($film->medias as $media)
                        @php
                            $src = Str::startsWith($media->url, ['http://', 'https://'])
                                ? $media->url
                                : Storage::url($media->url);
                        @endphp

                        <div class="bg-gray-800 p-3 rounded">
                            @if(Str::startsWith($media->type, 'image'))
                                <img src="{{ $src }}" class="rounded mb-2">
                            @endif

                            <form method="POST" action="{{ route('medias.delete', $media->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-400 hover:text-red-600 text-sm">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </main>
</x-layouts.app>

