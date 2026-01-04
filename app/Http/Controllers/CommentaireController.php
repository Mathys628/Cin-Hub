<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentaireController extends Controller
{
    public function store(Request $request)
    {
        Gate::authorize('create', Commentaire::class);

        $request->validate([
            'contenu' => 'required|string',
            'note' => 'nullable|integer|min:0|max:5',
            'film_id' => 'required|exists:films,id',
        ]);

        Commentaire::create([
            'contenu' => $request->contenu,
            'note' => $request->note,
            'film_id' => $request->film_id,
            'user_id' => auth()->id(),
            'statut' => 'en_attente',
        ]);

        return back()->with('success', 'Commentaire en attente de validation');
    }

    public function validateCommentaire(Commentaire $commentaire)
    {
        Gate::authorize('validate', Commentaire::class);

        $commentaire->update(['statut' => 'valide']);

        return back()->with('success', 'Commentaire validé');
    }

    public function destroy(Commentaire $commentaire)
    {
        Gate::authorize('delete', $commentaire);

        $commentaire->delete();

        return back()->with('success', 'Commentaire supprimé');
    }
    public function update(Request $request, Commentaire $commentaire)
    {
        Gate::authorize('update', $commentaire);

        $request->validate([
            'contenu' => 'required|string',
            'note' => 'nullable|integer|min:0|max:5',
        ]);

        $commentaire->update([
            'contenu' => $request->contenu,
            'note' => $request->note,
        ]);

        return back()->with('success', 'Commentaire modifié');
    }

}
