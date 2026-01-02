<?php

namespace App\Http\Controllers;

use App\Models\Acteur;
use Illuminate\Http\Request;

class ActeurController extends Controller
{
    public function show(Acteur $acteur)
    {
        // Charge les films avec pivot (role et note)
        $acteur->load('films');

        return view('acteurs.show', compact('acteur'));
    }
}
