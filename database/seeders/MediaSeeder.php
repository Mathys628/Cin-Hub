<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Media;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $inception = Film::where('titre', 'Inception')->first();
        if ($inception) {
            // Supprime tout média existant (au cas où)
            $inception->medias()->delete();

            // Ajoute l'affiche officielle
            $inception->medias()->create([
                'type' => 'image/jpeg',
                'url' => 'https://storage.googleapis.com/pod_public/1300/263129.jpg',
                'description' => 'Affiche officielle d\'Inception',
            ]);

            Media::factory()->count(2)->create([
                'film_id' => $inception->id,
            ]);
        }

        // Médias aléatoires pour tous les autres films
        $films = Film::where('titre', '!=', 'Inception')->get();
        foreach ($films as $film) {
            $count = rand(1, 3);
            Media::factory()->count($count)->create([
                'film_id' => $film->id,
            ]);
        }
    }
}
