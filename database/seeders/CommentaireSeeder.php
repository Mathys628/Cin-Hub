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

        foreach ($films as $film) {
            foreach ($users as $user) {
                Commentaire::create([
                    'titre'   => "Avis de {$user->name} sur {$film->titre}",
                    'content' => 'Super film !',
                    'note'    => 4.0,
                    'statut'  => 'validé',
                    'user_id' => $user->id,
                    'film_id' => $film->id,
                ]);
            }
        }
    }
}
