<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Film;

class FilmController extends Controller{

    public function index(Request $request){
        $films = Film::query();

        $search = request()->input('search', null);
        $searchCookie = request()->cookie('search', null);


        if (!isset($search) && !isset($searchCookie)) {
            $search = '';
        } else {
            if (!isset($search)) {
                $search = $searchCookie;
            }
        }

        Cookie::queue('search', $search, 10);

        if (!empty($search)) {
            $films = $films->where('titre', 'like', "%{$search}%");
        }

        $films = $films->get();

        return view('films.index', ['films' => $films, 'search' => $search]);
    }
}
