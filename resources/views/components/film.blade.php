<div class="max-w-md mx-auto bg-gray-800 text-white rounded-xl shadow-md overflow-hidden my-4 hover:shadow-lg transition-shadow duration-300">
    <div class="p-6">

        <div class="w-full bg-gray-800 my-4">
            @php
                $media = $film->medias->first();
            @endphp

            @if($media)
                <img
                    src="{{ $media->url }}"
                    alt="{{ $film->titre }}"
                    class="w-full h-auto object-contain">
            @else
                <img
                    src="https://us.123rf.com/450wm/koblizeek/koblizeek2204/koblizeek220400315/185376169-aucun-symbole-de-vecteur-d-image-ic%C3%B4ne-disponible-manquante-pas-de-galerie-pour-cet-espace-r%C3%A9serv%C3%A9.jpg?ver=6"
                    alt="{{ $film->titre }}"
                    class="w-full h-auto object-contain">
            @endif
        </div>

        <h2 class="text-2xl font-bold mb-2">{{ $film->titre ?? 'Titre inconnu' }}</h2>

        @if($film->date_sortie)
            <p class="text-gray-400 mb-1">
                Date de sortie : <span class="text-white">{{ \Carbon\Carbon::parse($film->date_sortie)->format('Y') }}</span>
            </p>
        @endif

        @if($film->duree)
            <p class="text-gray-400 mb-1">
                Durée : <span class="text-white">{{ $film->duree }} minutes</span>
            </p>
        @endif

        @if($film->note)
            <p class="text-gray-400 mb-1">
                Note moyenne : <span class="text-white">{{ $film->note }}/5</span>
            </p>
        @endif

        @if($film->synopsis)
            <p class="text-gray-400 mt-2">
                Synopsis : <span class="text-white">{{ \Illuminate\Support\Str::limit($film->synopsis, 100) }}</span>
            </p>
        @endif

    </div>
        <div class="px-6 pb-6">
            <a href="{{ route('films.show', $film) }}"
               class="block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200">
                En savoir plus
            </a>
        </div>
</div>
