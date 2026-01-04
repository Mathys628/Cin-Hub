<?php

namespace Database\Seeders;

use App\Models\Commentaire;
use App\Models\Film;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentaireSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $films = Film::all();

        $phrases = [
            "J'ai adoré ce film !",
            "Super film, je le recommande !",
            "Pas mal, mais un peu long...",
            "Le scénario est génial !",
            "Acteurs incroyables, j'ai passé un bon moment.",
            "Pas mon préféré, mais intéressant.",
            "La musique était top !",
            "Je ne m'attendais pas à ça, surprise agréable.",
            "Histoire captivante du début à la fin.",
            "Un film à revoir absolument !"
        ];

        foreach ($films as $film) {
            foreach ($users as $user) {
                $contenu = $phrases[array_rand($phrases)];
                $note = rand(1, 5);
                Commentaire::create([
                    'contenu' => $contenu,
                    'note'    => $note,
                    'statut'  => 'valide',
                    'user_id' => $user->id,
                    'film_id' => $film->id,
                ]);
            }
        }

    }
}
