<x-layouts.app>
    <main class="container mx-auto px-6 py-8">

        <h1 class="text-3xl font-bold mb-4">{{ $acteur->prenom }} {{ $acteur->nom }}</h1>

        <div class="bg-gray-100 p-4 rounded mb-6">
            <p><strong>Date de naissance :</strong> {{ $acteur->date_naissance }}</p>
            <p><strong>Nationalité :</strong> {{ $acteur->nationalite }}</p>
        </div>

        <h2 class="text-2xl font-bold mb-2">Films joués</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
            @foreach($acteur->films as $film)
                <div class="bg-gray-100 p-3 rounded mb-2">
                    <a href="{{ route('films.show', $film->id) }}" class="font-bold text-blue-600 hover:underline">
                        {{ $film->titre }}
                    </a>
                    <p>Rôle : {{ $film->pivot->role }}</p>
                    <p>Note : {{ $film->pivot->note ?? 'N/A' }}</p>
                </div>
            @endforeach
        </div>

        <a href="{{ url()->previous() }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded mt-4 inline-block">
            Retour au film
        </a>

    </main>
</x-layouts.app>
