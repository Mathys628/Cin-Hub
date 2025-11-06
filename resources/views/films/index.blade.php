<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des films</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 p-4 sm:p-8">
<div class="max-w-7xl mx-auto">

    <!-- Formulaire de recherche -->
    <form action="{{ route('film.index') }}" method="GET" class="mb-6">
        <input type="text" name="search" value="{{ $search }}" placeholder="Rechercher un film..." class="border px-3 py-2 rounded">
        <button type="submit" class="px-4 py-2 border rounded bg-gray-200 hover:bg-gray-300">Rechercher</button>

    </form>

    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-6 border-b pb-3">Liste des films</h1>

    @if($films->isNotEmpty())
        <ul>
            @foreach($films as $film)
                <x-film :film="$film" />
            @endforeach
        </ul>

    @else
        <h3>Aucun film trouvé</h3>
    @endif

</div>
</body>
</html>
