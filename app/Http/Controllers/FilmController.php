<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Film;

class FilmController extends Controller{

    public function index(Request $request){
        $query = Film::query();

        //On lit la valeur dans l'URL ou dans le cookie
        $search = $request->input('search', null);
        $searchCookie = $request->cookie('search', null);

        //Si aucune recherche dans l’URL, on utilise celle du cookie
        if (empty($search) && !empty($searchCookie)) {
            $search = $searchCookie;
        }

        //On enregistre la recherche actuelle dans un cookie
        Cookie::queue('search', $search ?? '', 10);

        //On applique le filtre
        if (!empty($search)) {
            $query->where('titre', 'like', "%{$search}%");
        }

        //On récupère les films triés
        $films = $query->orderBy('titre')->get();

        return view('films.index', [
            'films' => $films,
            'search' => $search
        ]);
    }

}
