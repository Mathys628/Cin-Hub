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

        $this->call([FilmSeeder::class,
            MediaSeeder::class,
            GenreSeeder::class,
            ActeurSeeder::class,
            FilmGenreSeeder::class,
            ParticipeSeeder::class,
            CommentaireSeeder::class
        ]);


    }
}
