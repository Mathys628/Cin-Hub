<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Film;
use App\Models\Commentaire;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeders pour films et commentaires
        $this->call(FilmSeeder::class);
        $this->call(CommentaireSeeder::class);

        // Création des utilisateurs avec rôles
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@cinehub.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $gestionnaire = User::factory()->create([
            'name' => 'Gestionnaire',
            'email' => 'gestionnaire@cinehub.test',
            'password' => bcrypt('password'),
            'role' => 'gestionnaire',
        ]);

        $user = User::factory()->create([
            'name' => 'Utilisateur',
            'email' => 'user@cinehub.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // Si tu veux ajouter des commentaires par défaut (optionnel)
        $films = Film::all();
        foreach ($films as $film) {
            Commentaire::create([
                'titre'   => 'Avis sur ' . $film->titre,
                'content' => 'Super film !',
                'note'    => 4.5,
                'statut'  => 'validé',
                'user_id' => $user->id,
                'film_id' => $film->id,
            ]);
        }
    }
}
