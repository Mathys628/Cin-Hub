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

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'nullable|string',
            'duree' => 'required|integer|min:1',
            'note' => 'nullable|numeric|min:0|max:5',
            'media' => 'nullable|url'
        ],[
            'titre.required' => 'Le titre du film est obligatoire.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'synopsis.string' => 'Le synopsis doit être une chaîne de caractères.',
            'date_sortie.required' => 'La date de sortie est obligatoire.',
            'date_sortie.date' => 'La date de sortie doit être une date valide.',
            'duree.required' => 'La durée est obligatoire.',
            'duree.integer' => 'La durée doit être un nombre entier.',
            'duree.min' => 'La durée doit être au moins de 1 minute.',
            'note.numeric' => 'La note doit être un nombre.',
            'note.min' => 'La note ne peut pas être inférieure à 0.',
            'note.max' => 'La note ne peut pas dépasser 5.',
            'media.url' => 'Le lien média doit être une URL valide.'
        ]);
        $film = new Film();
        $film->titre = $request->input('titre');
        $film->date_sortie = $request->input('date_sortie');
        $film->synopsis = $request->input('synopsis');
        $film->duree = $request->input('duree');
        $film->note = $request->input('note');
        if (isset($request->media)) {
            $film->media = $request->input('media');
        } else {
            $film->media = "https://via.placeholder.com/300x450.png/005599?text=movie+ipsam";
        }

        $film->save();

        return redirect()->route('films.index')->with('success', 'Film créé avec succès.');
    }

    public function show($id)
    {
        $film = Film::findOrFail($id);
        return view('films.show', compact('film'));
    }

    public function edit($id)
    {
        $film = Film::findOrFail($id);
        return view('films.edit', compact('film'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'nullable|string',
            'duree' => 'required|integer|min:1',
            'note' => 'nullable|numeric|min:0|max:5',
            'media' => 'nullable|url'
        ], [
            'titre.required' => 'Le titre du film est obligatoire.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'synopsis.string' => 'Le synopsis doit être une chaîne de caractères.',
            'date_sortie.required' => 'La date de sortie est obligatoire.',
            'date_sortie.date' => 'La date de sortie doit être une date valide.',
            'duree.required' => 'La durée est obligatoire.',
            'duree.integer' => 'La durée doit être un nombre entier.',
            'duree.min' => 'La durée doit être au moins de 1 minute.',
            'note.numeric' => 'La note doit être un nombre.',
            'note.min' => 'La note ne peut pas être inférieure à 0.',
            'note.max' => 'La note ne peut pas dépasser 5.',
            'media.url' => 'Le lien média doit être une URL valide.'
        ]);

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

    public function destroy($id)
    {
        $film = Film::findOrFail($id);
        $film->delete();

        return redirect()->route('films.index')->with('success', 'Film supprimé avec succès.');
    }
}

