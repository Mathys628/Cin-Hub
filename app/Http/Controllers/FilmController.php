<?php

namespace App\Http\Controllers;

use App\Models\Acteur;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Gate;
use App\Models\Film;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    /**
     * Afficher la liste des films (accessible à tous)
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Film::class);

        $query = Film::query();
        $type = $request->input('type', $request->cookie('type', 'All'));

        Cookie::queue('type', $type, 10);

        if ($type === 'court-métrage') {
            $query->where('duree', '<', 90);
        } elseif ($type === 'long-métrage') {
            $query->where('duree', '>=', 90);
        }

        $films = $query->orderBy('titre')->get();

        return view('films.index', compact('films', 'type'));
    }

    /**
     * Afficher les détails d'un film (authentifié)
     */
    public function show(Film $film)
    {
        Gate::authorize('view', $film);

        return view('films.show', compact('film'));
    }

    /**
     * Formulaire de création (gestionnaire/admin)
     */
    public function create()
    {
        Gate::authorize('create', Film::class);
        $genres = Genre::all();
        $acteurs = Acteur::all();
        return view('films.create', compact('genres','acteurs'));
    }

    /**
     * Sauvegarder un film (gestionnaire/admin)
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Film::class);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'nullable|string',
            'duree' => 'required|integer|min:1',
            'note' => 'nullable|numeric|min:0|max:5',
            'medias.*' => 'nullable|url',
            'media_files.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,pdf|max:20480',
            'genres.*' => 'nullable|exists:genres,id'
        ]);

        $film=Film::create($validated);

        if ($request->has('medias')) {
            foreach ($request->medias as $url) {
                if ($url) {
                    $film->medias()->create([
                        'url' => $url,
                        'type' => 'image'
                    ]);
                }
            }
        }

        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('public/medias', $filename); // stocke dans storage/app/public/medias

                $film->medias()->create([
                    'url' => Storage::url($path), // URL publique
                    'type' => $file->getMimeType()
                ]);
            }
        }

        $film->genres()->sync($request->input('genres', []));
        return redirect()->route('films.index')
            ->with('success', 'Film créé avec succès.');
    }

    /**
     * Formulaire d'édition (gestionnaire/admin)
     */
    public function edit(Film $film)
    {
        Gate::authorize('update', $film);
        $genres = \App\Models\Genre::all();
        $acteurs = Acteur::all();
        return view('films.edit', compact('film','genres','acteurs'));
    }

    /**
     * Mise à jour (gestionnaire/admin)
     */
    public function update(Request $request, Film $film)
    {
        Gate::authorize('update', $film);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'nullable|string',
            'duree' => 'required|integer|min:1',
            'note' => 'nullable|numeric|min:0|max:5',
            'medias.*' => 'nullable|url',
            'media_files.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,pdf|max:20480',
            'genres.*' => 'nullable|exists:genres,id'
        ]);

        $film->update($validated);

        if ($request->has('medias')) {
            foreach ($request->medias as $url) {
                if ($url) {
                    $film->medias()->create([
                        'url' => $url,
                        'type' => 'image'
                    ]);
                }
            }
        }

        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('public/medias', $filename);

                $film->medias()->create([
                    'url' => Storage::url($path),
                    'type' => $file->getMimeType()
                ]);
            }
        }

        // Médias via fichiers uploadés
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('public/medias', $filename);

                $film->medias()->create([
                    'url' => Storage::url($path),
                    'type' => $file->getMimeType()
                ]);
            }
        }

        // Synchronisation des genres
        $film->genres()->sync($request->input('genres', []));

        return redirect()->route('films.index')
            ->with('success', 'Film mis à jour avec succès.');
    }

    /**
     * Suppression (gestionnaire/admin)
     */
    public function destroy(Film $film)
    {
        Gate::authorize('delete', $film);

        $film->delete();

        return redirect()->route('films.index')
            ->with('success', 'Film supprimé avec succès.');
    }

    public function attachActeur(Request $request, Film $film)
    {
        $request->validate([
            'acteur_id' => 'required|exists:acteurs,id',
            'role' => 'required|string|max:255',
            'note' => 'nullable|numeric|min:0|max:5',
        ]);

        $film->acteurs()->syncWithoutDetaching([
            $request->acteur_id => [
                'role' => $request->role,
                'note' => $request->note
            ]
        ]);

        return redirect()->back()->with('success', 'Acteur ajouté au film.');
    }

}
