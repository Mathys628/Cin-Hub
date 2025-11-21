<x-layouts.app>
    <main class="container mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold mb-6">Modifier le film</h1>


        <form action="{{ route('films.update', $film->id) }}" method="POST">
            @csrf
            @method('PUT') {{-- Indique que c'est une requête PUT pour la mise à jour --}}

            <div class="mb-4">
                <label for="titre" class="block text-white mb-2">Titre</label>
                <input type="text" name="titre" id="titre" value="{{ old('titre', $film->titre) }}" class="w-full p-2 rounded bg-gray-700 text-white" required>
            </div>

            <div class="mb-4">
                <label for="media" class="block text-white mb-2">URL de l’affiche</label>
                <input type="text" name="media" id="media" value="{{ old('media', $film->media) }}" class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label for="synopsis" class="block text-white mb-2">Synopsis</label>
                <textarea name="synopsis" id="synopsis" class="w-full p-2 rounded bg-gray-700 text-white">{{ old('synopsis', $film->synopsis) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="date_sortie" class="block text-white mb-2">Date de sortie</label>
                <input type="date" name="date_sortie" id="date_sortie" value="{{ old('date_sortie', $film->date_sortie) }}" class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label for="duree" class="block text-white mb-2">Durée (minutes)</label>
                <input type="number" name="duree" id="duree" value="{{ old('duree', $film->duree) }}" class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label for="note" class="block text-white mb-2">Note moyenne</label>
                <input type="number" name="note" id="note" step="0.1" min="0" max="5" value="{{ old('note', $film->note) }}" class="w-full p-2 rounded bg-gray-700 text-white">
            </div>

            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded">Mettre à jour</button>
        </form>
    </main>
</x-layouts.app>

