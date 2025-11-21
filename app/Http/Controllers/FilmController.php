<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Film;

class FilmController extends Controller{

    public function index(Request $request){
        $query = Film::query();

        $type = $request->input('type', null);
        $typeCookie = $request->cookie('type', null);

        // Déterminer le type à utiliser
        if (!isset($type) && !isset($typeCookie)) {
            $type = 'All';
        } elseif (!isset($type)) {
            $type = $typeCookie;
        }

        Cookie::queue('type', $type, 10);

        if ($type == 'court-métrage') {
            $query->where('duree', '<', 90);
        } elseif ($type == 'long-métrage') {
            $query->where('duree', '>=', 90);
        }

        // Récupérer les films triés par titre
        $films = $query->orderBy('titre')->get();

        return view('films.index', [
            'films' => $films,
            'type' => $type
        ]);
    }

    public function create()
    {
        return view('films.create');
    }

    /**
     * ENREGISTREMENT D'UN FILM
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'nullable|string',
            'duree' => 'required|integer|min:1',
            'note' => 'nullable|numeric|min:0|max:5',
            'media' => 'nullable|url'
        ]);

        // Création
        $film = new Film();
        $film->titre = $request->input('titre');
        $film->date_sortie = $request->input('date_sortie');
        $film->synopsis = $request->input('synopsis');
        $film->duree = $request->input('duree');
        $film->note = $request->input('note');
        $film->media = $request->input('media');
        $film->save();

        return redirect()->route('films.index')->with('success', 'Film créé avec succès.');
    }

    /**
     * AFFICHER UN FILM
     */
    public function show($id)
    {
        $film = Film::findOrFail($id);
        return view('films.show', compact('film'));
    }

    /**
     * FORMULAIRE D'ÉDITION
     */
    public function edit($id)
    {
        $film = Film::findOrFail($id);
        return view('films.edit', compact('film'));
    }

    /**
     * MISE À JOUR D'UN FILM
     */
    public function update(Request $request, $id)
    {
        // Validation
        $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'nullable|string',
            'duree' => 'required|integer|min:1',
            'note' => 'nullable|numeric|min:0|max:5',
            'media' => 'nullable|url'
        ]);

        // Mise à jour
        $film = Film::findOrFail($id);
        $film->titre = $request->input('titre');
        $film->date_sortie = $request->input('date_sortie');
        $film->synopsis = $request->input('synopsis');
        $film->duree = $request->input('duree');
        $film->note = $request->input('note');
        $film->media = $request->input('media');
        $film->save();

        return redirect()->route('films.index')->with('success', 'Film mis à jour avec succès.');
    }
    /**
     * SUPPRIMER UN FILM
     */
    public function destroy($id)
    {
        $film = Film::findOrFail($id);
        $film->delete();

        return redirect()->route('films.index')->with('success', 'Film supprimé avec succès.');
    }
}

