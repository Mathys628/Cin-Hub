<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Film::create([
            'titre' => 'Inception',
            'date_sortie' => '2010-07-16',
            'synopsis' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
            'duree' => 148,
            'note' => 4.8,
            'media'=>'https://c8.alamy.com/compfr/2jkyd0t/l-affiche-de-film-creation-2010-2jkyd0t.jpg'
        ]);
        Film::factory()->count(10)->create();


    }
}
