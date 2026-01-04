<div class="inline-block bg-gray-200 text-gray-800 px-2 py-1 rounded mr-1">
    <a href="{{ route('acteurs.show', $acteur->id) }}" >
        {{ $acteur->nom }} {{ $acteur->prenom }}
    </a>

    @if($pivot)
        <p><strong>Rôle :</strong>  {{ $pivot->role }}</p>
        <p><strong>Note : </strong>{{ $pivot->note ?? 'N/A' }}</p>
    @endif
</div>
