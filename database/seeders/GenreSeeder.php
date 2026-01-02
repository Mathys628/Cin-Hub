<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = [
            'Action', 'Aventure', 'Comédie', 'Drame', 'Horreur',
            'Science-Fiction', 'Fantasy', 'Thriller', 'Animation', 'Documentaire'
        ];

        foreach ($genres as $genre) {
            Genre::firstOrCreate(['nom' => $genre]);
        }
    }
}
