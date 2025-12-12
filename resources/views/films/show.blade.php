<x-layouts.app>
    <main class="container mx-auto px-6 py-8">
        <div class="max-w-4xl mx-auto bg-gray-800 text-white rounded-xl shadow-md overflow-hidden">
            <div class="w-full bg-gray-800 my-4">

                @if(\Illuminate\Support\Str::contains($film->media, 'via.placeholder.com'))
                    <img
                        src="https://us.123rf.com/450wm/koblizeek/koblizeek2204/koblizeek220400315/185376169-aucun-symbole-de-vecteur-d-image-ic%C3%B4ne-disponible-manquante-pas-de-galerie-pour-cet-espace-r%C3%A9serv%C3%A9.jpg?ver=6"
                        alt="{{ $film->titre }}"
                        class="w-full h-auto object-contain">
                @else
                    <img
                        src="{{ $film->media }}"
                        alt="{{ $film->titre }}"
                        class="w-full h-auto object-contain">
                @endif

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
            </div>
        </div>
    </main>
</x-layouts.app>
