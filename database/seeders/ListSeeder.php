<?php

namespace Database\Seeders;

use App\Models\ListRumah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ListRumah::factory()->count(10)->create();
    }
}
