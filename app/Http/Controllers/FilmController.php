<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Film;

class FilmController extends Controller{

    public function index(Request $request){
        $search = $request->query('search', '');

        $query = Film::query();
        if (!empty($search)) {
            $query->where('titre', 'like', "%{$search}%");
        }

        $films = $query->orderBy('titre')->get();

        return view('films.index', [
            'films' => $films,
            'search' => $search
        ]);
    }
}
