<!DOCTYPE html>
<html lang="fr">
<x-header></x-header>
<x-navigation></x-navigation>
<body>
<div>

    <form action="{{ route('film.index') }}" method="GET">
        <label for="type">Filtrer par type :</label>
        <select name="type" id="type">
            <option value="All" @if($type == 'All') selected @endif>Tous</option>
            <option value="long-métrage" @if($type == 'long-métrage') selected @endif>Long-métrage</option>
            <option value="court-métrage" @if($type == 'court-métrage') selected @endif>Court-métrage</option>
        </select>
        <button type="submit">
            Filtrer
        </button>
    </form>

    <h1>Liste des films</h1>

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
<x-footer></x-footer>
</html>
