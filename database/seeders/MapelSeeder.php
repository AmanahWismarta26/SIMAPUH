<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mapel;

class MapelSeeder extends Seeder
{
    public function run(): void
    {
        $mapelList = ['Al-Qur\'an', 'Hadits', 'Nahwu'];

        foreach ($mapelList as $mapel) {
            Mapel::create(['nama' => $mapel]);
        }
    }
}
