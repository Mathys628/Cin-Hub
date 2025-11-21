<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Film>
 */
class FilmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(),
            'date_sortie' => $this->faker->date(),
            'synopsis' => $this->faker->paragraph(),
            'duree' => $this->faker->numberBetween(40,180),
            'note' => $this->faker->randomFloat( 1, 0,5),
            'media' => $this->faker->imageUrl(300, 450, 'movie', true),

        ];
    }
}
