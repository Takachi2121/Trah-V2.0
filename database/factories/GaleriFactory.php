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
    return fake()->unique()->randomElement([
        [
            'judul' => 'Rumah Keluarga Besar Wijaya',
            'deskripsi' => 'Rumah utama yang menjadi tempat berkumpul seluruh anggota keluarga besar pada acara penting.',
            'type' => 'trah',
            'gambar' => 'rumah1.jpg',
        ],
        [
            'judul' => 'Rumah Pak Budi',
            'deskripsi' => 'Hunian keluarga yang nyaman dengan suasana lingkungan yang tenang dan asri.',
            'type' => 'rumahgue',
            'gambar' => 'rumah2.jpg',
        ],
        [
            'judul' => 'Rumah Trah Santoso',
            'deskripsi' => 'Tempat silaturahmi keluarga besar yang rutin digunakan untuk pertemuan tahunan.',
            'type' => 'trah',
            'gambar' => 'rumah3.png',
        ],
    ]);
}
}
