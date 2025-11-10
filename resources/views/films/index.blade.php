<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des films</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-900 text-white min-h-screen flex flex-col">

<x-header></x-header>
<x-navigation></x-navigation>

<div class="container mx-auto px-6 py-8 flex-1">
    <form action="{{ route('film.index') }}" method="GET" class="mb-6 flex items-center gap-4">
        <label for="type" class="text-lg">Filtrer par type :</label>
        <select name="type" id="type" class="border rounded px-2 py-1 bg-gray-800 text-white">
            <option value="All" @if($type == 'All') selected @endif>Tous</option>
            <option value="long-métrage" @if($type == 'long-métrage') selected @endif>Long-métrage</option>
            <option value="court-métrage" @if($type == 'court-métrage') selected @endif>Court-métrage</option>
        </select>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-1 rounded">Filtrer</button>
    </form>

    <h1 class="text-3xl font-bold mb-6">Liste des films</h1>

    @if($films->isNotEmpty())
        <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($films as $film)
                <x-film :film="$film" />
            @endforeach
        </ul>
    @else
        <h3 class="text-xl text-gray-400">Aucun film trouvé</h3>
    @endif
</div>

<x-footer></x-footer>
</body>
</html>
