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

}
