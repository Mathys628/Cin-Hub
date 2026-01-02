<?php

namespace Database\Factories;

use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Media>
 */
class MediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(['image/jpeg', 'video/mp4', 'application/pdf']),
            'url' => 'https://picsum.photos/400?random=' . rand(1,9999),
            'description' => fake()->sentence(),
        ];
    }
}
