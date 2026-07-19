<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Galeri::create([
            'judul' => 'Rumah Keluarga Besar Wijaya',
            'deskripsi' => 'Rumah utama yang menjadi tempat berkumpul seluruh anggota keluarga besar pada acara penting.',
            'type' => 'trah',
            'gambar' => 'rumah1.jpg',
        ]);
        Galeri::create([
            'judul' => 'Rumah Pak Budi',
            'deskripsi' => 'Hunian keluarga yang nyaman dengan suasana lingkungan yang tenang dan asri.',
            'type' => 'rumahgue',
            'gambar' => 'rumah2.jpg',
        ]);
        Galeri::create([
            'judul' => 'Rumah Trah Santoso',
            'deskripsi' => 'Tempat silaturahmi keluarga besar yang rutin digunakan untuk pertemuan tahunan.',
            'type' => 'trah',
            'gambar' => 'rumah3.png',
        ]);
    }
}
