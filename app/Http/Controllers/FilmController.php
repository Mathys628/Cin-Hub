<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Gate;
use App\Models\Film;

class FilmController extends Controller
{
    public function __construct()
    {
        // Appliquer la politique sur toutes les méthodes
        $this->authorizeResource(Film::class, 'film');
    }

    /**
     * Afficher la liste des films (accessible à tous)
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Film::class); // Tous peuvent voir

        $query = Film::query();
        $type = $request->input('type', $request->cookie('type', 'All'));

        Cookie::queue('type', $type, 10);

        if ($type == 'court-métrage') {
            $query->where('duree', '<', 90);
        } elseif ($type == 'long-métrage') {
            $query->where('duree', '>=', 90);
        }

        $films = $query->orderBy('titre')->get();

        return view('films.index', [
            'films' => $films,
            'type' => $type
        ]);
    }

    /**
     * Afficher les détails d'un film (authentifié)
     */
    public function show(Film $film)
    {
        Gate::authorize('view', $film); // Seulement les utilisateurs connectés
        return view('films.show', compact('film'));
    }

    /**
     * Formulaire de création (gestionnaire/admin)
     */
    public function create()
    {
        $this->authorize('create', Film::class);
        return view('films.create');
    }

    /**
     * Stocker un nouveau film (gestionnaire/admin)
     */
    public function store(Request $request)
    {
        $this->authorize('create', Film::class);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'nullable|string',
            'duree' => 'required|integer|min:1',
            'note' => 'nullable|numeric|min:0|max:5',
            'media' => 'nullable|url'
        ]);

        $validated['media'] = $validated['media'] ?? "https://via.placeholder.com/300x450.png/005599?text=movie+ipsam";

        Film::create($validated);

        return redirect()->route('films.index')->with('success', 'Film créé avec succès.');
    }

    /**
     * Formulaire de modification (gestionnaire/admin)
     */
    public function edit(Film $film)
    {
        $this->authorize('update', $film);
        return view('films.edit', compact('film'));
    }

    /**
     * Mettre à jour un film (gestionnaire/admin)
     */
    public function update(Request $request, Film $film)
    {
        $this->authorize('update', $film);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'nullable|string',
            'duree' => 'required|integer|min:1',
            'note' => 'nullable|numeric|min:0|max:5',
            'media' => 'nullable|url'
        ]);

        $film->update($validated);

        return redirect()->route('films.index')->with('success', 'Film mis à jour avec succès.');
    }

    /**
     * Supprimer un film (gestionnaire/admin)
     */
    public function destroy(Film $film)
    {
        $this->authorize('delete', $film);

        $film->delete();

        return redirect()->route('films.index')->with('success', 'Film supprimé avec succès.');
    }
}
