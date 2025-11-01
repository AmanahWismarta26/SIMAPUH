<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Jenjang;

class JenjangSeeder extends Seeder
{
    public function run(): void
    {
        Jenjang::firstOrCreate(['nama' => 'MTs']);
        Jenjang::firstOrCreate(['nama' => 'MA']);
    }
}