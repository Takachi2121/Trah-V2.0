<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ListRumah>
 */
class ListRumahFactory extends Factory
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
            'nama_rumah' => fake()->sentence(),
            'kategori_id' => fake()->numberBetween(1, 5),
            'detail_rumah' => fake()->sentence(),
            'harga_rumah' => fake()->numberBetween(100000000, 1000000000),
            'link_maps' => 'https://www.google.com/maps/search/?api=1&query=' . fake()->latitude() . ',' . fake()->longitude(),
            'jml_kamar' => fake()->numberBetween(1, 3),
            'jml_km' => fake()->numberBetween(1, 3),
            'luas' => fake()->numberBetween(120, 300),
            'park_area' => fake()->numberBetween(1, 2),
            'img' => fake()->randomElement($images),
        ];
    }
}
