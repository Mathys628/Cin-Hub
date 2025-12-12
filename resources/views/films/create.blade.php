<x-layouts.app>
    <main class="container mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold mb-6">Ajouter un nouveau film</h1>


        <form action="{{ route('films.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="titre" class="block text-black mb-2">Titre</label>
                <input type="text" name="titre" id="titre" value="{{ old('titre') }}" class="w-full p-2 rounded bg-gray-700 text-white" required>
            </div>

            <!-- Médias (URL) -->
            <div class="mb-4">
                <label class="block text-black mb-2">URL(s) des médias</label>
                <input type="text" name="medias[]" class="w-full p-2 rounded bg-gray-700 text-white mb-2" placeholder="https://exemple.com/image1.jpg">
                <input type="text" name="medias[]" class="w-full p-2 rounded bg-gray-700 text-white mb-2" placeholder="https://exemple.com/image2.jpg">
            </div>

            <!-- Médias (Upload fichiers) -->
            <div class="mb-4">
                <label class="block text-black mb-2">Ou télécharger des fichiers</label>
                <input type="file" name="media_files[]" multiple class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label for="synopsis" class="block text-black mb-2">Synopsis</label>
                <textarea name="synopsis" id="synopsis" class="w-full p-2 rounded bg-gray-700 text-white">{{ old('synopsis') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="date_sortie" class="block text-black mb-2">Date de sortie</label>
                <input type="date" name="date_sortie" id="date_sortie" value="{{ old('date_sortie') }}" class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label for="duree" class="block text-black mb-2">Durée (minutes)</label>
                <input type="number" name="duree" id="duree" value="{{ old('duree') }}" class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label for="note" class="block text-black mb-2">Note moyenne</label>
                <input type="number" name="note" id="note" step="0.1" min="0" max="5" value="{{ old('note') }}" class="w-full p-2 rounded bg-gray-700 text-white">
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


            <h2 class="text-xl font-bold mb-2">Ajouter jusqu'à 6 acteurs</h2>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-4">
                @for($i = 0; $i < 6; $i++)
                    <div class="border border-gray-500 rounded p-3 bg-gray-800">
                        <label for="acteurs[{{ $i }}]" class="block mb-1 text-white font-semibold">Acteur {{ $i+1 }}</label>
                        <select name="acteurs[{{ $i }}]" class="w-full p-1 rounded bg-gray-700 text-white">
                            <option value="">-- Aucun --</option>
                            @foreach($acteurs as $acteur)
                                <option value="{{ $acteur->id }}" @if(isset($film) && $film->acteurs->contains($acteur->id)) selected @endif>
                                    {{ $acteur->nom }} {{ $acteur->prenom }}
                                </option>
                            @endforeach
                        </select>

                        <label for="roles[{{ $i }}]" class="block mt-2 mb-1 text-white font-semibold">Rôle</label>
                        <input type="text" name="roles[{{ $i }}]" class="w-full p-1 rounded bg-gray-700 text-white"
                               value="{{ old('roles.'.$i) ?? ($film->acteurs[$i]->pivot->role ?? '') }}">

                        <label for="notes[{{ $i }}]" class="block mt-2 mb-1 text-white font-semibold">Note</label>
                        <input type="number" name="notes[{{ $i }}]" step="0.1" min="0" max="5"
                               class="w-full p-1 rounded bg-gray-700 text-white"
                               value="{{ old('notes.'.$i) ?? ($film->acteurs[$i]->pivot->note ?? '') }}">
                    </div>
                @endfor
            </div>





            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded">Ajouter le film</button>
        </form>
    </main>
</x-layouts.app>
