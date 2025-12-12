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




            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded">Mettre à jour</button>
        </form>
    </main>
</x-layouts.app>

