<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParticipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $films = \App\Models\Film::all();
        $acteurs = \App\Models\Acteur::all();

        foreach ($films as $film) {
            $acteursFilm = $acteurs->random(rand(2, 5));
            foreach ($acteursFilm as $acteur) {
                \App\Models\Participe::create([
                    'film_id' => $film->id,
                    'acteur_id' => $acteur->id,
                    'role' => fake()->jobTitle(),
                    'note' => fake()->numberBetween(1, 10)
                ]);
            }
        }
    }
}
