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
        $rumah = [
            [
                'nama_rumah' => 'Rumah Minimalis Asri',
                'detail_rumah' => 'Rumah bergaya minimalis dengan 2 kamar tidur, cocok untuk keluarga kecil.',
                'img' => 'rumah1.jpg',
            ],
            [
                'nama_rumah' => 'Rumah Modern Harmoni',
                'detail_rumah' => 'Hunian modern dengan pencahayaan alami, ruang tamu luas, dan lingkungan yang nyaman.',
                'img' => 'rumah2.jpg',
            ],
            [
                'nama_rumah' => 'Rumah Keluarga Sejahtera',
                'detail_rumah' => 'Rumah nyaman dengan halaman depan yang luas dan akses mudah ke berbagai fasilitas umum.',
                'img' => 'rumah3.png',
            ],
        ];

        $data = fake()->randomElement($rumah);

        return [
            'nama_rumah' => $data['nama_rumah'],
            'kategori_id' => fake()->numberBetween(1, 5),
            'detail_rumah' => $data['detail_rumah'],
            'harga_rumah' => fake()->numberBetween(100000000, 1000000000),
            'link_maps' => 'https://www.google.com/maps/search/?api=1&query=' . fake()->latitude() . ',' . fake()->longitude(),
            'jml_kamar' => fake()->numberBetween(1, 3),
            'jml_km' => fake()->numberBetween(1, 3),
            'luas' => fake()->numberBetween(120, 300),
            'park_area' => fake()->numberBetween(1, 2),
            'img' => $data['img'],
        ];
    }
}
