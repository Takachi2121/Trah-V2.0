<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Galeri>
 */
class GaleriFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $images = ['rumah1.jpg', 'rumah2.jpg', 'rumah3.png'];

        return [
            'judul' => fake()->sentence(),
            'deskripsi' => fake()->paragraph(),
            'type' => fake()->randomElement(['trah', 'rumahgue']),
            'gambar' => fake()->randomElement($images),
        ];
    }
}
