<div>
    <h2>{{ $film->titre ?? 'Titre inconnu' }}</h2>
    @if($film->date_sortie)
        <p>Date de sortie : {{ \Carbon\Carbon::parse($film->date_sortie)->format('Y') }}</p>
    @endif
    @if($film->duree)
        <p>Durée : {{ $film->duree }} minutes</p>
    @endif
    @if($film->note)
        <p>Note moyenne : {{ $film->note }}/5</p>
    @endif
    @if($film->synopsis)
        <p>Synopsis : {{ \Illuminate\Support\Str::limit($film->synopsis, 100) }}</p>
    @endif
</div>
