<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Genre>
 */
class GenreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->unique()->randomElement([
                'Action', 'Aventure', 'Comédie', 'Drame', 'Horreur',
                'Science-Fiction', 'Fantasy', 'Thriller', 'Animation', 'Documentaire'
            ])
        ];
    }
}
