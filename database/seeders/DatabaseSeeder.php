<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserAndRoleSeeder::class,
            JenjangSeeder::class,
            PeriodeSeeder::class,
            TingkatanSeeder::class,
            KelasSeeder::class,
            MapelSeeder::class,
            PengujiKelasMapelSeeder::class,
            PengasuhSeeder::class,
        ]);
    }
}
